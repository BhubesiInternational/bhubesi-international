<?php
// How long a client file is kept. Tshusumetso's rule: until the capital is deployed or rejected and all parties
// are satisfied. Staff close the engagement when that is true; an administrator then deletes the file, which
// removes everything the portal holds about the client (see delete_client_file). The Privacy Policy states the same.

declare(strict_types=1);

const CLOSE_OUTCOMES = [
    'deployed' => 'Capital deployed',
    'rejected' => 'Capital rejected',
    'withdrawn' => 'Client withdrew',
];

function is_closed(array $client): bool
{
    return !empty($client['closed_at']);
}

/** Close the engagement. Staff confirm that the outcome is final and that nothing is outstanding with any party. */
function close_engagement(array $user, array $client, string $outcome, bool $settled, string $note): void
{
    if (!is_staff($user)) abort(403, 'Only Tshusumetso staff can close an engagement.');
    if (is_closed($client)) abort(409, 'This engagement is already closed.');
    if (!isset(CLOSE_OUTCOMES[$outcome])) abort(422, 'Choose the outcome.');
    if (!$settled) abort(422, 'Tick the box to confirm that all parties are satisfied and nothing is outstanding.');
    db_update('clients', (int) $client['id'], ['closed_at' => date('Y-m-d H:i:s'), 'closed_outcome' => $outcome, 'closed_by_email' => $user['email']]);
    log_activity((int) $client['id'], $user, 'Closed the engagement', CLOSE_OUTCOMES[$outcome] . ($note !== '' ? ' · ' . $note : ''));
    send_mail($client['client_user_email'], 'Your engagement with Tshusumetso is closed',
        "Dear client,\n\nYour engagement with Tshusumetso for {$client['company_name']} is now closed (" . CLOSE_OUTCOMES[$outcome] . ").\n\n"
        . "Under our Privacy Policy we keep a client file only until the capital is deployed or rejected and all parties are satisfied. "
        . "Your file, including your onboarding pack, signed agreements and portal account, will now be deleted from the client portal.\n\n"
        . "Before then you can sign in and download a copy of your information from \"My data journey\":\n" . site_url('/portal/journey') . "\n\n"
        . "If anything is still outstanding, reply to this email or write to " . COMPANY['email'] . " and we will keep the file open.\n\nTshusumetso");
}

/** Undo a closure made in error (administrators). */
function reopen_engagement(array $user, array $client): void
{
    if ($user['role'] !== 'admin') abort(403, 'Only an administrator can reopen an engagement.');
    if (!is_closed($client)) abort(409, 'This engagement is open.');
    db_update('clients', (int) $client['id'], ['closed_at' => null, 'closed_outcome' => null, 'closed_by_email' => null]);
    log_activity((int) $client['id'], $user, 'Reopened the engagement');
}

/**
 * Permanently delete a closed client file: uploaded files, the client file and everything linked to it (onboarding
 * pack, agreements, documents, committee submission), the website onboarding form, the client's portal account and
 * the file's activity record. One line stays in the activity log to show that a file was deleted, without names.
 */
function delete_client_file(array $user, array $client, string $typedName): void
{
    if ($user['role'] !== 'admin') abort(403, 'Only an administrator can delete a client file.');
    if (!is_closed($client)) abort(409, 'Close the engagement before deleting the file.');
    if (!same_name($typedName, $client['company_name'])) abort(422, 'Type the company name exactly as shown to confirm.');
    $id = (int) $client['id'];
    $docs = db_all('SELECT stored_name FROM documents WHERE client_id = ?', [$id]);
    $summary = 'Client file #' . $id . ', opened ' . fmt_date($client['created_at']) . ', closed ' . fmt_date($client['closed_at'])
        . ' (' . (CLOSE_OUTCOMES[$client['closed_outcome']] ?? 'closed') . ')';
    db_transaction(function () use ($id, $client) {
        db_run('DELETE FROM onboarding_requests WHERE client_id = ?' . ($client['onboarding_request_id'] ? ' OR id = ?' : ''),
            $client['onboarding_request_id'] ? [$id, (int) $client['onboarding_request_id']] : [$id]);
        db_run('DELETE FROM activity WHERE client_id = ?', [$id]);
        db_run("DELETE FROM users WHERE email = ? AND role = 'client'", [$client['client_user_email']]);
        db_run('DELETE FROM clients WHERE id = ?', [$id]); // onboarding, agreements, documents, submissions follow by cascade
    });
    foreach ($docs as $d) delete_document_file($d);
    log_activity(null, $user, 'Deleted a closed client file', $summary);
}
