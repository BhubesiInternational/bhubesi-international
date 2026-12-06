<?php
// The client file and its workflow: onboarding pack, agreements, documents, the eight project gates, release to the
// credit committee and the committee's decision. Every change writes a line to the activity log.
//
// Stage flow: onboarding → verification → committee → approved | declined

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

// Wording shown to the client and stored with each signature. Have it reviewed by your attorney before go-live.
const AGREEMENTS = [
    'mutual_nda' => [
        'title' => 'Mutual non-disclosure agreement',
        'term' => '36-month term',
        'term_months' => 36,
        'confidentiality_years' => 5,
        'non_circumvention_months' => 0,
        'body' => "Each party keeps the other's information confidential, uses it only to evaluate the proposed engagement, and does not disclose it to third parties. Confidentiality obligations survive termination for 5 years.",
    ],
    'non_circumvention' => [
        'title' => 'Non-circumvention agreement',
        'term' => '24-month non-circumvention',
        'term_months' => 36,
        'confidentiality_years' => 5,
        'non_circumvention_months' => 24,
        'body' => 'Neither party will circumvent the other by dealing directly with introduced parties, including access to the Kings Forum. Tshusumetso Financial Solutions is the entry point to the Kings Forum for the duration of this agreement.',
    ],
];

const DOC_CATEGORIES = ['Company registration', 'Tax', 'B-BBEE', 'Financials', 'Ownership', 'Project evidence', 'Insurance', 'Other'];
const DOC_EXTENSIONS = [
    'pdf' => ['application/pdf'],
    'png' => ['image/png'],
    'jpg' => ['image/jpeg'],
    'jpeg' => ['image/jpeg'],
    'doc' => ['application/msword', 'application/vnd.ms-office', 'application/CDFV2', 'application/x-ole-storage'],
    'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip', 'application/octet-stream'],
    'xlsx' => ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/zip', 'application/octet-stream'],
    'csv' => ['text/csv', 'text/plain', 'application/csv', 'text/x-comma-separated-values'],
];
const DOC_STATUS_LABELS = ['pending' => 'Awaiting review', 'verified' => 'Verified', 'rejected' => 'Query raised'];

const DECISION_LABELS = [
    'submitted' => 'Submitted',
    'in_review' => 'In review',
    'approved' => 'Approved',
    'declined' => 'Declined',
    'referred' => 'Referred back',
];

// The onboarding pack: one page of company fields, then repeatable tables, then a review step.
const COMPANY_FIELDS = [
    ['key' => 'legal_name', 'label' => 'Registered legal name'],
    ['key' => 'trading_name', 'label' => 'Trading name'],
    ['key' => 'registration_number', 'label' => 'Registration number', 'placeholder' => 'e.g. 2014/123456/07'],
    ['key' => 'date_registered', 'label' => 'Date registered', 'type' => 'date'],
    ['key' => 'sector', 'label' => 'Sector'],
    ['key' => 'bbbee_level', 'label' => 'B-BBEE level'],
    ['key' => 'employees', 'label' => 'Employees'],
    ['key' => 'annual_turnover', 'label' => 'Annual turnover (ZAR)'],
    ['key' => 'website', 'label' => 'Website'],
    ['key' => 'registered_address', 'label' => 'Registered address', 'textarea' => true, 'span' => 2],
    ['key' => 'operating_address', 'label' => 'Operating address', 'textarea' => true, 'span' => 2],
    ['key' => 'company_summary', 'label' => 'Company profile', 'textarea' => true, 'span' => 2, 'placeholder' => 'What the company does, its track record and the mandate it is seeking'],
];

const ONBOARDING_LISTS = [
    'ownership' => ['label' => 'Ownership', 'item' => 'Shareholder', 'add' => 'Add shareholder', 'blurb' => 'Every shareholder and their percentage of the entity.', 'fields' => [
        ['key' => 'shareholder', 'label' => 'Shareholder'], ['key' => 'registration', 'label' => 'ID / registration no.'],
        ['key' => 'percentage', 'label' => 'Shareholding %'], ['key' => 'role', 'label' => 'Role'],
    ]],
    'contacts' => ['label' => 'Key contacts', 'item' => 'Contact', 'add' => 'Add contact', 'blurb' => 'Who Tshusumetso deals with day to day.', 'fields' => [
        ['key' => 'name', 'label' => 'Full name'], ['key' => 'role', 'label' => 'Position'],
        ['key' => 'email', 'label' => 'Email', 'type' => 'email'], ['key' => 'phone', 'label' => 'Phone', 'type' => 'tel'],
    ]],
    'projects' => ['label' => 'Project portfolio', 'item' => 'Project', 'add' => 'Add project', 'blurb' => 'Delivered and current projects that evidence capability.', 'fields' => [
        ['key' => 'name', 'label' => 'Project'], ['key' => 'client_name', 'label' => 'Client / sponsor'],
        ['key' => 'value', 'label' => 'Value (ZAR)'], ['key' => 'year', 'label' => 'Year'], ['key' => 'status', 'label' => 'Status'],
        ['key' => 'description', 'label' => 'Description', 'textarea' => true, 'span' => 2],
    ]],
    'stakeholders' => ['label' => 'Stakeholders', 'item' => 'Stakeholder', 'add' => 'Add stakeholder', 'blurb' => 'Parties with an interest in the mandate.', 'fields' => [
        ['key' => 'name', 'label' => 'Stakeholder'], ['key' => 'relationship', 'label' => 'Relationship'],
        ['key' => 'interest', 'label' => 'Interest / influence', 'textarea' => true, 'span' => 2],
    ]],
    'risks' => ['label' => 'Risks', 'item' => 'Risk', 'add' => 'Add risk', 'blurb' => 'Known risks and how each is mitigated.', 'fields' => [
        ['key' => 'description', 'label' => 'Risk', 'textarea' => true, 'span' => 2], ['key' => 'category', 'label' => 'Category'],
        ['key' => 'likelihood', 'label' => 'Likelihood'], ['key' => 'impact', 'label' => 'Impact'],
        ['key' => 'mitigation', 'label' => 'Mitigation', 'textarea' => true, 'span' => 2],
    ]],
    'conflicts' => ['label' => 'Conflicts', 'item' => 'Conflict', 'add' => 'Add conflict', 'blurb' => 'Declare any actual or potential conflict of interest.', 'fields' => [
        ['key' => 'party', 'label' => 'Party'], ['key' => 'nature', 'label' => 'Nature of the conflict', 'textarea' => true, 'span' => 2],
        ['key' => 'mitigation', 'label' => 'Mitigation', 'textarea' => true, 'span' => 2],
    ]],
];

const MAX_LIST_ROWS = 40;

// --- activity ---------------------------------------------------------------------------------------------------

function log_activity(?int $clientId, ?array $user, string $action, string $detail = ''): void
{
    db_insert('activity', [
        'client_id' => $clientId,
        'actor_email' => $user['email'] ?? '',
        'actor_name' => $user['full_name'] ?? '',
        'actor_role' => $user['role'] ?? '',
        'action' => mb_substr($action, 0, 200),
        'detail' => mb_substr($detail, 0, 500),
        'ip' => client_ip(),
    ]);
}

// --- gates ------------------------------------------------------------------------------------------------------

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

// --- client files -----------------------------------------------------------------------------------------------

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

function ensure_agreements(int $clientId): void
{
    foreach (AGREEMENTS as $type => $a) {
        db_run(
            'INSERT IGNORE INTO agreements (client_id, agreement_type, status, term_months, confidentiality_years, non_circumvention_months) VALUES (?, ?, ?, ?, ?, ?)',
            [$clientId, $type, 'pending', $a['term_months'], $a['confidentiality_years'], $a['non_circumvention_months']]
        );
    }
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

// --- onboarding pack --------------------------------------------------------------------------------------------

function blank_onboarding(): array
{
    $data = [];
    foreach (COMPANY_FIELDS as $f) $data[$f['key']] = '';
    foreach (ONBOARDING_LISTS as $key => $_) $data[$key] = [];
    return $data;
}

/** Keep only known fields, as text, with at most 40 rows per table. Wholly empty rows are dropped. */
function sanitize_onboarding(array $src): array
{
    $out = [];
    foreach (COMPANY_FIELDS as $f) $out[$f['key']] = mb_substr(trim((string) (is_scalar($src[$f['key']] ?? null) ? $src[$f['key']] : '')), 0, 4000);
    foreach (ONBOARDING_LISTS as $key => $list) {
        $rows = is_array($src[$key] ?? null) ? array_values($src[$key]) : [];
        $clean = [];
        foreach ($rows as $row) {
            if (!is_array($row)) continue;
            $r = [];
            foreach ($list['fields'] as $f) $r[$f['key']] = mb_substr(trim((string) (is_scalar($row[$f['key']] ?? null) ? $row[$f['key']] : '')), 0, 2000);
            if (implode('', $r) !== '') $clean[] = $r;
            if (count($clean) >= MAX_LIST_ROWS) break;
        }
        $out[$key] = $clean;
    }
    return $out;
}

function save_onboarding(array $user, array $client, array $data, bool $submit): void
{
    if (!is_staff($user) && $client['stage'] !== 'onboarding') {
        abort(409, 'The onboarding pack can only be changed while the file is at onboarding. Contact your credit analyst if something needs correcting.');
    }
    $data = sanitize_onboarding($data);
    if ($submit && $data['legal_name'] === '') abort(422, 'Enter the registered legal name before submitting the pack.');
    $existing = db_one('SELECT * FROM onboarding WHERE client_id = ?', [$client['id']]);
    $row = ['data' => json_encode($data, JSON_UNESCAPED_UNICODE)];
    if ($submit) $row += ['status' => 'submitted', 'submitted_at' => now()];
    if ($existing) db_update('onboarding', (int) $existing['id'], $row);
    else db_insert('onboarding', $row + ['client_id' => $client['id']]);

    // Keep the file's headline details in step with the pack.
    $changes = [];
    if ($data['legal_name'] !== '') $changes['company_name'] = $data['legal_name'];
    if ($data['registration_number'] !== '') $changes['registration_number'] = $data['registration_number'];
    if ($changes) db_update('clients', (int) $client['id'], $changes);

    log_activity((int) $client['id'], $user, $submit ? 'Submitted the onboarding pack' : 'Saved onboarding progress');
    if ($submit) notify_staff("Onboarding pack submitted: {$changes['company_name']}", "{$user['full_name']} submitted the onboarding pack for {$changes['company_name']}.\n\nOpen the client file: " . site_url('/portal/clients/' . $client['id']));
}

// --- agreements -------------------------------------------------------------------------------------------------

function same_name(string $a, string $b): bool
{
    $n = fn($s) => mb_strtolower(preg_replace('/\s+/u', ' ', trim($s)));
    return $n($a) !== '' && $n($a) === $n($b);
}

function sign_agreement(array $user, array $client, string $type, string $name, string $capacity, string $signature): void
{
    if (!isset(AGREEMENTS[$type])) abort(422, 'Unknown agreement.');
    if (is_staff($user)) abort(403, 'Only the client signs the agreements.');
    $agreement = db_one('SELECT * FROM agreements WHERE client_id = ? AND agreement_type = ?', [$client['id'], $type]);
    if (!$agreement) abort(404, 'Agreement not found.');
    if ($agreement['status'] === 'signed') abort(409, 'This agreement is already signed.');
    if (trim($name) === '' || trim($capacity) === '') abort(422, 'Enter your full name and the capacity in which you sign.');
    if (!same_name($name, $signature)) abort(422, 'Type your full name exactly as entered above to sign.');
    $a = AGREEMENTS[$type];
    $signedAt = now();
    db_update('agreements', (int) $agreement['id'], [
        'status' => 'signed',
        'terms_text' => $a['title'] . "\n" . $a['term'] . "\n\n" . $a['body'],
        'signatory_name' => trim($name),
        'signatory_capacity' => trim($capacity),
        'signatory_email' => $user['email'],
        'signature' => trim($signature),
        'signed_at' => $signedAt,
        'effective_until' => date('Y-m-d H:i:s', strtotime("+{$agreement['term_months']} months", strtotime($signedAt))),
        'signer_ip' => client_ip(),
        'signer_user_agent' => user_agent(),
    ]);
    db_update('clients', (int) $client['id'], ['signatory_name' => trim($name), 'signatory_capacity' => trim($capacity), 'signatory_email' => $user['email']]);
    log_activity((int) $client['id'], $user, 'Signed the ' . strtolower($a['title']), trim($name) . ', ' . trim($capacity));
}

// --- documents --------------------------------------------------------------------------------------------------

function upload_dir(): string
{
    $dir = STORAGE . '/uploads';
    if (!is_dir($dir)) mkdir($dir, 0750, true);
    return $dir;
}

function documents_editable(array $client): bool
{
    return in_array($client['stage'], ['onboarding', 'verification'], true);
}

function upload_document(array $user, array $client, array $file, string $title, string $category): void
{
    if (!documents_editable($client)) abort(409, 'Documents can only be added while the file is at onboarding or verification.');
    if (!in_array($category, DOC_CATEGORIES, true)) abort(422, 'Choose a document category.');
    $max = (int) config('portal.max_upload_mb', 20) * 1024 * 1024;
    $err = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
    if ($err === UPLOAD_ERR_NO_FILE) abort(422, 'Choose a file to upload.');
    if ($err === UPLOAD_ERR_INI_SIZE || $err === UPLOAD_ERR_FORM_SIZE || ($file['size'] ?? 0) > $max) {
        abort(422, 'That file is larger than ' . config('portal.max_upload_mb', 20) . ' MB.');
    }
    if ($err !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) abort(422, 'The upload did not complete. Please try again.');

    $original = mb_substr(basename(str_replace('\\', '/', (string) $file['name'])), 0, 250);
    $ext = strtolower(pathinfo($original, PATHINFO_EXTENSION));
    if (!isset(DOC_EXTENSIONS[$ext])) abort(422, 'Upload a PDF, image (PNG or JPG), Word, Excel or CSV file.');
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']) ?: 'application/octet-stream';
    if (!in_array($mime, DOC_EXTENSIONS[$ext], true)) abort(422, 'That file does not look like a .' . $ext . ' file. Please check it and try again.');

    $stored = bin2hex(random_bytes(16)) . '.' . $ext;
    $target = upload_dir() . '/' . $stored;
    if (!move_uploaded_file($file['tmp_name'], $target)) abort(500, 'The file could not be saved. Please try again.');
    chmod($target, 0640);
    $title = trim($title) !== '' ? mb_substr(trim($title), 0, 200) : mb_substr(pathinfo($original, PATHINFO_FILENAME), 0, 200);
    db_insert('documents', [
        'client_id' => $client['id'],
        'title' => $title,
        'category' => $category,
        'stored_name' => $stored,
        'file_name' => $original,
        'mime_type' => $mime,
        'file_size' => filesize($target),
        'sha256' => hash_file('sha256', $target),
        'uploaded_by_email' => $user['email'],
    ]);
    log_activity((int) $client['id'], $user, 'Uploaded a document', "{$title} ({$category})");
}

function find_document(int $id): array
{
    $doc = db_one('SELECT * FROM documents WHERE id = ?', [$id]);
    if (!$doc) abort(404, 'That document does not exist, or was removed when the pack went to the credit committee.');
    return $doc;
}

function delete_document_file(array $doc): void
{
    $path = upload_dir() . '/' . basename($doc['stored_name']);
    if (is_file($path)) unlink($path);
}

function remove_document(array $user, array $client, array $doc): void
{
    if (!documents_editable($client)) abort(409, 'Documents can only be removed while the file is at onboarding or verification.');
    if (!is_staff($user) && $doc['status'] === 'verified') abort(409, 'A verified document cannot be removed. Contact your credit analyst.');
    delete_document_file($doc);
    db_run('DELETE FROM documents WHERE id = ?', [$doc['id']]);
    log_activity((int) $client['id'], $user, 'Removed a document', $doc['title']);
}

/** Send the file to staff. Clients cannot download files back once uploaded. */
function stream_document(array $doc): never
{
    $path = upload_dir() . '/' . basename($doc['stored_name']);
    if (!is_file($path)) abort(404, 'The file is missing from storage.');
    $inline = in_array($doc['mime_type'], ['application/pdf', 'image/png', 'image/jpeg'], true) && query_str('download', 1) !== '1';
    $name = preg_replace('/[^\w.\- ]+/u', '_', $doc['file_name']);
    header('Content-Type: ' . ($inline ? $doc['mime_type'] : 'application/octet-stream'));
    header('Content-Length: ' . filesize($path));
    header('Content-Disposition: ' . ($inline ? 'inline' : 'attachment') . '; filename="' . $name . '"; filename*=UTF-8\'\'' . rawurlencode($doc['file_name']));
    header('Cache-Control: private, no-store');
    header("Content-Security-Policy: default-src 'none'; img-src 'self'; style-src 'unsafe-inline'; sandbox");
    readfile($path);
    exit;
}

// --- workflow ---------------------------------------------------------------------------------------------------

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

function submit_for_verification(array $user, int $clientId): void
{
    $b = client_bundle($clientId, false);
    $client = $b['client'];
    $s = $b['stats'];
    if ($client['stage'] !== 'onboarding') abort(409, 'This pack has already been submitted.');
    $missing = [];
    if (!$s['onboardingSubmitted']) $missing[] = 'submit the onboarding pack';
    if (!$s['agreementsSigned']) $missing[] = 'sign both agreements';
    if ($s['documentsTotal'] === 0) $missing[] = 'upload at least one document';
    if ($missing) abort(422, 'Before submitting: ' . implode(', ', $missing) . '.');
    db_update('clients', (int) $client['id'], [
        'stage' => 'verification',
        'gates' => json_encode(advance_gates($client['gates'], 5)),
        'submitted_for_verification_at' => now(),
    ]);
    log_activity((int) $client['id'], $user, 'Submitted the pack for verification', $s['documentsTotal'] . ' documents');
    notify_staff("Ready for verification: {$client['company_name']}", "{$client['company_name']} has submitted its pack ({$s['documentsTotal']} documents) for verification.\n\nOpen the verification queue: " . site_url('/portal/verification'));
}

function review_document(array $user, array $doc, string $status, string $notes): void
{
    if (!isset(DOC_STATUS_LABELS[$status])) abort(422, 'Unknown review status.');
    if ($status === 'rejected' && trim($notes) === '') abort(422, 'Say what is wrong so the client can fix it.');
    $client = find_client((int) $doc['client_id']);
    if (!documents_editable($client)) abort(409, 'This file has moved past verification.');
    db_update('documents', (int) $doc['id'], [
        'status' => $status,
        'review_notes' => mb_substr(trim($notes), 0, 2000),
        'reviewer_email' => $user['email'],
        'reviewed_at' => now(),
    ]);
    $action = ['verified' => 'Verified a document', 'rejected' => 'Raised a query on a document', 'pending' => 'Returned a document to the queue'][$status];
    log_activity((int) $client['id'], $user, $action, $doc['title'] . (trim($notes) !== '' ? ' — ' . trim($notes) : ''));
    if ($status === 'rejected') {
        send_mail($client['client_user_email'], 'A query on one of your documents', "Hello,\n\nYour credit analyst has raised a query on \"{$doc['title']}\":\n\n" . trim($notes) . "\n\nSign in to the portal to upload a corrected document: " . site_url('/portal/documents') . "\n\nTshusumetso");
    }
}

function next_committee_reference(): string
{
    $year = date('Y');
    $last = (string) db_value('SELECT reference FROM credit_submissions WHERE reference LIKE ? ORDER BY id DESC LIMIT 1', ["TFS-CC-{$year}-%"]);
    $n = $last ? (int) substr($last, -4) + 1 : 1;
    return sprintf('TFS-CC-%s-%04d', $year, $n);
}

/**
 * Release a verified pack to the credit committee. The committee works from the summary; the uploaded files are
 * deleted from the server (data minimisation), and the deletion is recorded on the submission.
 */
function release_to_committee(array $user, int $clientId): string
{
    $b = client_bundle($clientId, false);
    $client = $b['client'];
    $s = $b['stats'];
    if ($client['stage'] !== 'verification') abort(409, 'Only a file at verification can be released to the committee.');
    if (!$s['onboardingSubmitted'] || !$s['agreementsSigned']) abort(422, 'The onboarding pack must be submitted and both agreements signed.');
    if (!$s['allVerified']) abort(422, 'Every document must be verified first. ' . ($s['pending'] + $s['rejected']) . ' still need attention.');

    $reference = '';
    db_transaction(function () use ($user, $b, $client, &$reference) {
        $reference = next_committee_reference();
        $summary = array_map(fn($d) => ['title' => $d['title'], 'category' => $d['category']], $b['documents']);
        foreach ($b['documents'] as $d) delete_document_file($d);
        db_run('DELETE FROM documents WHERE client_id = ?', [$client['id']]);
        $gates = advance_gates($client['gates'], 6);
        db_insert('credit_submissions', [
            'client_id' => $client['id'],
            'reference' => $reference,
            'company_name' => $client['company_name'],
            'submitted_by_email' => $user['email'],
            'submitted_at' => now(),
            'status' => 'submitted',
            'documents_count' => count($summary),
            'documents_summary' => json_encode($summary, JSON_UNESCAPED_UNICODE),
            'gates_snapshot' => json_encode($gates),
            'purge_status' => 'complete',
            'purge_at' => now(),
            'purge_summary' => count($summary) . (count($summary) === 1 ? ' document' : ' documents') . ' deleted from the portal on release',
        ]);
        db_update('clients', (int) $client['id'], ['stage' => 'committee', 'gates' => json_encode($gates)]);
        log_activity((int) $client['id'], $user, 'Released the pack to the credit committee', $reference . ' · ' . count($summary) . (count($summary) === 1 ? ' document purged' : ' documents purged'));
    });
    return $reference;
}

function record_decision(array $user, int $submissionId, string $status, string $notes): void
{
    if (!in_array($status, ['in_review', 'approved', 'declined', 'referred'], true)) abort(422, 'Unknown decision.');
    $sub = db_one('SELECT * FROM credit_submissions WHERE id = ?', [$submissionId]);
    if (!$sub) abort(404, 'That submission does not exist.');
    $client = find_client((int) $sub['client_id']);
    if (in_array($status, ['approved', 'declined', 'referred'], true) && trim($notes) === '') abort(422, 'Record the committee\'s reasons.');
    db_update('credit_submissions', (int) $sub['id'], [
        'status' => $status,
        'decision_notes' => mb_substr(trim($notes), 0, 4000),
        'decided_by_email' => $user['email'],
        'decided_at' => now(),
    ]);
    $changes = match ($status) {
        'approved' => ['stage' => 'approved', 'gates' => json_encode(advance_gates($client['gates'], 7))],
        'declined' => ['stage' => 'declined'],
        default => ['stage' => 'committee'],
    };
    db_update('clients', (int) $client['id'], $changes);
    log_activity((int) $client['id'], $user, 'Recorded a committee decision', $sub['reference'] . ': ' . DECISION_LABELS[$status]);
    if (in_array($status, ['approved', 'declined', 'referred'], true)) {
        send_mail($client['client_user_email'], "Credit committee outcome: {$sub['reference']}", "Hello,\n\nThe credit committee has recorded an outcome on your application ({$sub['reference']}): " . DECISION_LABELS[$status] . ".\n\nSign in to the portal for details: " . site_url('/portal/submission') . "\n\nTshusumetso");
    }
}

function notify_staff(string $subject, string $body): void
{
    $to = (array) config('notify_emails', []);
    if ($to) send_mail($to, $subject, $body);
}

// --- staff overview ---------------------------------------------------------------------------------------------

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
