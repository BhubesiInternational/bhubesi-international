<?php
// The two agreements each client signs: a mutual NDA and a non-circumvention agreement.
//
// Every client has their own copy of each, with its own random reference. The wording comes from
// content/agreements/*.txt and is filled in only with Tshusumetso's details and this client's own details and
// particulars. When the client signs, the exact text is stored with a SHA-256 fingerprint, so a later change to the
// template never alters an agreement that is already signed.

declare(strict_types=1);

const AGREEMENTS = [
    'mutual_nda' => [
        'title' => 'Mutual non-disclosure agreement',
        'file' => 'mutual-nda.txt',
        'prefix' => 'NDA',
        'summary' => 'Both parties keep each other\'s information confidential and use it only for the purpose of this engagement.',
        'term_months' => 36,
        'confidentiality_years' => 5,
        'non_circumvention_months' => 0,
    ],
    'non_circumvention' => [
        'title' => 'Non-circumvention agreement',
        'file' => 'non-circumvention.txt',
        'prefix' => 'NCA',
        'summary' => 'Neither party bypasses the other to deal directly with funders, investors or partners the other introduces.',
        'term_months' => 36,
        'confidentiality_years' => 5,
        'non_circumvention_months' => 24,
    ],
];

/** A random reference such as NDA-2026-7K4QM2XD. Unrelated to any other client's, and not sequential. */
function random_reference(string $prefix): string
{
    $alphabet = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ'; // no 0/O or 1/I, so it can be read aloud
    $code = '';
    for ($i = 0; $i < 8; $i++) $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
    return $prefix . '-' . date('Y') . '-' . $code;
}

function unique_reference(string $prefix, string $table): string
{
    for ($try = 0; $try < 10; $try++) {
        $ref = random_reference($prefix);
        if (!db_value("SELECT 1 FROM {$table} WHERE reference = ?", [$ref])) return $ref;
    }
    throw new RuntimeException('Could not create a unique reference.');
}

/** The purpose written into a new client's agreements, from their own website request if there is one. */
function default_agreement_purpose(int $clientId): string
{
    $project = (string) db_value(
        'SELECT r.project_name FROM clients c JOIN onboarding_requests r ON r.id = c.onboarding_request_id WHERE c.id = ?',
        [$clientId]
    );
    return $project !== ''
        ? "evaluating, structuring and raising funding for the Client's project known as \"{$project}\""
        : 'evaluating a possible engagement in which Tshusumetso advises the Client on structuring and raising funding for its projects';
}

function ensure_agreements(int $clientId): void
{
    foreach (AGREEMENTS as $type => $a) {
        if (db_value('SELECT 1 FROM agreements WHERE client_id = ? AND agreement_type = ?', [$clientId, $type])) continue;
        db_insert('agreements', [
            'client_id' => $clientId,
            'agreement_type' => $type,
            'reference' => unique_reference($a['prefix'], 'agreements'),
            'purpose' => default_agreement_purpose($clientId),
            'term_months' => $a['term_months'],
            'confidentiality_years' => $a['confidentiality_years'],
            'non_circumvention_months' => $a['non_circumvention_months'],
        ]);
    }
}

/** [text, version] of a template file. The version changes whenever the file's wording changes. */
function agreement_template(string $type): array
{
    $file = APP_ROOT . '/content/agreements/' . AGREEMENTS[$type]['file'];
    $text = (string) file_get_contents($file);
    return [str_replace("\r\n", "\n", trim($text)), substr(hash('sha256', $text), 0, 12)];
}

/** The client details an agreement needs, taken from this client's own pack and file. */
function agreement_client_details(array $client, ?array $onboardingData): array
{
    $d = $onboardingData ?? [];
    $pick = fn(string ...$values) => trim((string) (array_values(array_filter($values, fn($v) => trim((string) $v) !== ''))[0] ?? ''));
    return [
        'client_name' => $pick($d['legal_name'] ?? '', $client['company_name']),
        'client_registration' => $pick($d['registration_number'] ?? '', $client['registration_number']),
        'client_address' => preg_replace('/\s*\n\s*/', ', ', $pick($d['registered_address'] ?? '', $d['operating_address'] ?? '')),
    ];
}

/** What is still missing before the client can sign: labels of the company profile fields to fill in. */
function agreement_missing_details(array $details): array
{
    $missing = [];
    if ($details['client_name'] === '' || str_ends_with($details['client_name'], '— client file')) $missing[] = 'registered legal name';
    if ($details['client_registration'] === '') $missing[] = 'registration number';
    if ($details['client_address'] === '') $missing[] = 'registered address';
    return $missing;
}

/** The agreement as this client sees it: the signed text once signed, otherwise the template filled in now. */
function render_agreement(array $agreement, array $client, ?array $onboardingData): string
{
    if ($agreement['status'] === 'signed' && $agreement['terms_text']) return $agreement['terms_text'];
    [$template] = agreement_template($agreement['agreement_type']);
    $details = agreement_client_details($client, $onboardingData);
    $values = [
        'reference' => $agreement['reference'],
        'provider_name' => COMPANY['legal_name'],
        'provider_registration' => COMPANY['registration'],
        'provider_address' => COMPANY['street'] . ', ' . COMPANY['locality'] . ', ' . COMPANY['postal_code'],
        'purpose' => $agreement['purpose'],
        'term_months' => (string) $agreement['term_months'],
        'confidentiality_years' => (string) $agreement['confidentiality_years'],
        'non_circumvention_months' => (string) $agreement['non_circumvention_months'],
    ];
    foreach ($details as $key => $value) $values[$key] = $value !== '' ? $value : '[' . str_replace('client_', '', $key) . ' not yet provided]';
    return preg_replace_callback('/\{\{\s*(\w+)\s*\}\}/', fn($m) => $values[$m[1]] ?? $m[0], $template);
}

/** Agreement text as HTML: the first line is the title, "1. Heading" lines are headings, the rest paragraphs. */
function agreement_html(string $text): string
{
    $blocks = preg_split('/\n\s*\n/', trim($text));
    $html = '';
    foreach ($blocks as $i => $block) {
        $lines = explode("\n", trim($block));
        if ($i === 0 && count($lines) === 1) {
            $html .= '<h2 class="ag-title">' . e($lines[0]) . '</h2>';
            continue;
        }
        if (preg_match('/^\d+\.\s/', $lines[0])) {
            $html .= '<h3 class="ag-h">' . e(array_shift($lines)) . '</h3>';
        }
        foreach ($lines as $line) {
            if (trim($line) !== '') $html .= '<p' . (preg_match('/^\([a-z]\)/', $line) ? ' class="ag-item"' : '') . '>' . e($line) . '</p>';
        }
    }
    return $html;
}

function find_agreement(int $clientId, string $type): array
{
    if (!isset(AGREEMENTS[$type])) abort(404, 'Unknown agreement.');
    ensure_agreements($clientId);
    return db_one('SELECT * FROM agreements WHERE client_id = ? AND agreement_type = ?', [$clientId, $type]);
}

/** Staff set the particulars of this client's agreement before the client signs it. */
function update_agreement_particulars(array $user, array $client, string $type, string $purpose, int $term, int $confYears, int $ncMonths): void
{
    if (!is_staff($user)) abort(403, 'Only staff can change the particulars of an agreement.');
    $agreement = find_agreement((int) $client['id'], $type);
    if ($agreement['status'] === 'signed') abort(409, 'This agreement is already signed and cannot be changed.');
    $purpose = trim($purpose);
    if (mb_strlen($purpose) < 15) abort(422, 'Describe the purpose of the engagement in a sentence.');
    if ($term < 1 || $term > 120 || $confYears < 0 || $confYears > 20 || $ncMonths < 0 || $ncMonths > 120) abort(422, 'Check the periods: term 1 to 120 months, confidentiality 0 to 20 years, non-circumvention 0 to 120 months.');
    if ($type === 'non_circumvention' && $ncMonths < 1) abort(422, 'Set the non-circumvention period.');
    db_update('agreements', (int) $agreement['id'], [
        'purpose' => mb_substr($purpose, 0, 600),
        'term_months' => $term,
        'confidentiality_years' => $confYears,
        'non_circumvention_months' => $type === 'non_circumvention' ? $ncMonths : 0,
    ]);
    log_activity((int) $client['id'], $user, 'Set the particulars of the ' . strtolower(AGREEMENTS[$type]['title']), $agreement['reference']);
}

function same_name(string $a, string $b): bool
{
    $n = fn($s) => mb_strtolower(preg_replace('/\s+/u', ' ', trim($s)));
    return $n($a) !== '' && $n($a) === $n($b);
}

function sign_agreement(array $user, array $client, string $type, string $name, string $capacity, string $signature, bool $accepted): void
{
    if (!isset(AGREEMENTS[$type])) abort(422, 'Unknown agreement.');
    if (is_staff($user)) abort(403, 'Only the client signs the agreements.');
    $agreement = find_agreement((int) $client['id'], $type);
    if ($agreement['status'] === 'signed') abort(409, 'This agreement is already signed.');

    $onboarding = db_one('SELECT data FROM onboarding WHERE client_id = ?', [$client['id']]);
    $data = $onboarding ? (json_decode((string) $onboarding['data'], true) ?: []) : [];
    $missing = agreement_missing_details(agreement_client_details($client, $data));
    if ($missing) abort(422, 'Before signing, add the company\'s ' . implode(', ', $missing) . ' on the Company profile step, so the agreement names the right entity.');
    if (trim($name) === '' || trim($capacity) === '') abort(422, 'Enter your full name and the capacity in which you sign.');
    if (!$accepted) abort(422, 'Confirm that you have read the agreement and are authorised to sign it.');
    if (!same_name($name, $signature)) abort(422, 'Type your full name exactly as entered above to sign.');

    [, $version] = agreement_template($type);
    $text = render_agreement($agreement, $client, $data);
    $signedAt = now();
    db_update('agreements', (int) $agreement['id'], [
        'status' => 'signed',
        'terms_text' => $text,
        'terms_sha256' => hash('sha256', $text),
        'template_version' => $version,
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
    log_activity((int) $client['id'], $user, 'Signed the ' . strtolower(AGREEMENTS[$type]['title']), $agreement['reference'] . ' · ' . trim($name) . ', ' . trim($capacity));
    send_mail(
        $user['email'],
        AGREEMENTS[$type]['title'] . ' signed: ' . $agreement['reference'],
        "Hello {$user['full_name']},\n\nYou signed the " . strtolower(AGREEMENTS[$type]['title']) . " (reference {$agreement['reference']}) for "
        . $client['company_name'] . ' on ' . fmt_date($signedAt, true) . ".\n\nYou can read and print the signed agreement at any time in the portal:\n"
        . site_url('/portal/agreements/' . $type) . "\n\nFingerprint of the signed text (SHA-256): " . hash('sha256', $text) . "\n\nTshusumetso"
    );
}
