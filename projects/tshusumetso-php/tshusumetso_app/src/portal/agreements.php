<?php
// The mutual NDA and non-circumvention agreement each client signs.

declare(strict_types=1);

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

function ensure_agreements(int $clientId): void
{
    foreach (AGREEMENTS as $type => $a) {
        db_run(
            'INSERT IGNORE INTO agreements (client_id, agreement_type, status, term_months, confidentiality_years, non_circumvention_months) VALUES (?, ?, ?, ?, ?, ?)',
            [$clientId, $type, 'pending', $a['term_months'], $a['confidentiality_years'], $a['non_circumvention_months']]
        );
    }
}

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
