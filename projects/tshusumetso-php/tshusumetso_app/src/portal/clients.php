<?php
// Client files: the stage of each file, the eight project checkpoints and the figures shown on dashboards.

declare(strict_types=1);

const GATE_NAMES = ['Origination', 'Screening', 'Pre-feasibility', 'Feasibility', 'Structuring', 'Due diligence', 'Credit committee', 'Financial close'];

const GATE_STATUS_LABELS = ['pending' => 'Not started', 'active' => 'In progress', 'complete' => 'Complete'];

const STAGE_LABELS = [
    'onboarding' => 'Onboarding',
    'verification' => 'Verification',
    'committee' => 'Credit committee',
    'approved' => 'Approved',
    'declined' => 'Declined',
];

function default_gates(): array
{
    $gates = [];
    foreach (GATE_NAMES as $i => $_) $gates[] = ['gate' => $i, 'status' => $i === 0 ? 'active' : 'pending', 'notes' => '', 'updated_date' => null];
    return $gates;
}

/** Gates before $active are complete, $active is in progress, the rest have not started. Notes are kept. */
function advance_gates(array $gates, int $active): array
{
    $gates = normalise_gates($gates);
    foreach ($gates as $i => &$g) {
        $status = $i < $active ? 'complete' : ($i === $active ? 'active' : 'pending');
        if ($g['status'] !== $status) {
            $g['status'] = $status;
            $g['updated_date'] = now();
        }
    }
    return $gates;
}

function normalise_gates(mixed $gates): array
{
    $gates = is_string($gates) ? json_list($gates) : (is_array($gates) ? $gates : []);
    $out = default_gates();
    foreach ($gates as $g) {
        $i = (int) ($g['gate'] ?? -1);
        if (!isset($out[$i])) continue;
        $out[$i] = [
            'gate' => $i,
            'status' => isset(GATE_STATUS_LABELS[$g['status'] ?? '']) ? $g['status'] : 'pending',
            'notes' => (string) ($g['notes'] ?? ''),
            'updated_date' => $g['updated_date'] ?? null,
        ];
    }
    return $out;
}

function find_client(int $id): array
{
    $client = db_one('SELECT * FROM clients WHERE id = ?', [$id]);
    if (!$client) abort(404, 'That client file does not exist.');
    $client['gates'] = normalise_gates($client['gates']);
    return $client;
}

function client_for_user(array $user): ?array
{
    $client = db_one('SELECT * FROM clients WHERE client_user_email = ?', [$user['email']]);
    if ($client) $client['gates'] = normalise_gates($client['gates']);
    return $client;
}

/** Create a client file. Used when staff invite a client, and on a client's first sign-in if they have none. */
function create_client(array $fields, ?array $actor): array
{
    $id = db_insert('clients', $fields + ['gates' => json_encode(default_gates()), 'stage' => 'onboarding']);
    ensure_agreements($id);
    log_activity($id, $actor, 'Opened a client file', $fields['company_name'] ?? '');
    return find_client($id);
}

function ensure_client_for_user(array $user, bool $selfRegistered = false): array
{
    $client = client_for_user($user);
    if ($client) {
        ensure_agreements((int) $client['id']);
        return $client;
    }
    return create_client([
        'company_name' => $user['full_name'] ? $user['full_name'] . ' — client file' : 'New client file',
        'client_user_email' => $user['email'],
        'signatory_name' => $user['full_name'],
        'signatory_email' => $user['email'],
        'self_registered' => $selfRegistered ? 1 : 0,
    ], $user);
}

/** Everything about one client file, as both the client and staff screens need it. */
function client_bundle(int $clientId, bool $withActivity = true): array
{
    $client = find_client($clientId);
    $onboarding = db_one('SELECT * FROM onboarding WHERE client_id = ?', [$clientId]);
    if ($onboarding) $onboarding['data'] = json_decode((string) $onboarding['data'], true) ?: [];
    $agreements = [];
    foreach (db_all('SELECT * FROM agreements WHERE client_id = ?', [$clientId]) as $a) $agreements[$a['agreement_type']] = $a;
    $documents = db_all('SELECT * FROM documents WHERE client_id = ? ORDER BY created_at DESC, id DESC', [$clientId]);
    $submission = db_one('SELECT * FROM credit_submissions WHERE client_id = ? ORDER BY id DESC LIMIT 1', [$clientId]);
    $activity = $withActivity ? db_all('SELECT * FROM activity WHERE client_id = ? ORDER BY id DESC LIMIT 50', [$clientId]) : [];
    return [
        'client' => $client,
        'onboarding' => $onboarding,
        'agreements' => $agreements,
        'documents' => $documents,
        'submission' => $submission,
        'activity' => $activity,
        'stats' => build_stats($client, $onboarding, $agreements, $documents),
    ];
}

function build_stats(array $client, ?array $onboarding, array $agreements, array $documents): array
{
    $gates = $client['gates'];
    $count = fn(string $s) => count(array_filter($documents, fn($d) => $d['status'] === $s));
    $ndaSigned = ($agreements['mutual_nda']['status'] ?? '') === 'signed';
    $ncSigned = ($agreements['non_circumvention']['status'] ?? '') === 'signed';
    $submitted = ($onboarding['status'] ?? '') === 'submitted';
    $current = 0;
    foreach ($gates as $g) if ($g['status'] === 'active') { $current = $g['gate']; break; }
    return [
        'documentsTotal' => count($documents),
        'verified' => $count('verified'),
        'pending' => $count('pending'),
        'rejected' => $count('rejected'),
        'gatesComplete' => count(array_filter($gates, fn($g) => $g['status'] === 'complete')),
        'currentGate' => $current,
        'onboardingSubmitted' => $submitted,
        'ndaSigned' => $ndaSigned,
        'ncSigned' => $ncSigned,
        'agreementsSigned' => $ndaSigned && $ncSigned,
        'readyForVerification' => $submitted && $ndaSigned && $ncSigned && count($documents) > 0,
        'allVerified' => count($documents) > 0 && $count('verified') === count($documents),
    ];
}

function can_access_client(array $user, array $client): bool
{
    return is_staff($user) || strcasecmp($client['client_user_email'], $user['email']) === 0;
}

function update_gate(array $user, array $client, int $gate, string $status, string $notes): void
{
    if (!isset(GATE_NAMES[$gate]) || !isset(GATE_STATUS_LABELS[$status])) abort(422, 'Unknown gate or status.');
    if (!is_staff($user) && $client['stage'] !== 'onboarding') abort(409, 'Checkpoints are managed by your credit analyst from verification onwards.');
    $gates = $client['gates'];
    $gates[$gate]['status'] = $status;
    $gates[$gate]['notes'] = mb_substr(trim($notes), 0, 2000);
    $gates[$gate]['updated_date'] = now();
    db_update('clients', (int) $client['id'], ['gates' => json_encode($gates)]);
    log_activity((int) $client['id'], $user, 'Updated a checkpoint', GATE_NAMES[$gate] . ': ' . GATE_STATUS_LABELS[$status]);
}

function staff_metrics(): array
{
    $stages = [];
    foreach (db_all('SELECT stage, COUNT(*) n FROM clients GROUP BY stage') as $r) $stages[$r['stage']] = (int) $r['n'];
    return [
        'stages' => $stages,
        'clients' => array_sum($stages),
        'docsPending' => (int) db_value("SELECT COUNT(*) FROM documents d JOIN clients c ON c.id = d.client_id WHERE d.status = 'pending' AND c.stage IN ('onboarding','verification')"),
        'committeeOpen' => (int) db_value("SELECT COUNT(*) FROM credit_submissions WHERE status IN ('submitted','in_review')"),
        'newEnquiries' => (int) db_value("SELECT COUNT(*) FROM web_enquiries WHERE status = 'new'"),
        'newRequests' => (int) db_value("SELECT COUNT(*) FROM onboarding_requests WHERE status = 'new'"),
    ];
}
