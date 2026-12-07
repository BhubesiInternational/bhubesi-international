<?php
// Each client's data journey: what the portal holds about that one client, where it is, who can see it, and every
// step it has been through, from the website form to the committee decision. Everything here is read with the
// client's own id, so one client's journey never contains another client's information.

declare(strict_types=1);

/** The stages of a client's data, in order, each with its date and state for this client. */
function data_journey_stages(array $b, ?array $request): array
{
    $c = $b['client'];
    $s = $b['stats'];
    $sub = $b['submission'];
    $act = fn(string $action) => db_value('SELECT MIN(created_at) FROM activity WHERE client_id = ? AND action LIKE ?', [$c['id'], $action . '%']);
    $signedDates = array_filter(array_map(fn($a) => $a['signed_at'], $b['agreements']));
    $stages = [
        ['Collected', 'Your details reach Tshusumetso through the website form or an invitation, and a client file is opened.', $request['created_at'] ?? $c['created_at'], true],
        ['Profile and agreements', 'You complete the company profile and sign the NDA and non-circumvention agreement.', $s['onboardingSubmitted'] && $s['agreementsSigned'] ? max([$b['onboarding']['submitted_at'] ?? '', ...$signedDates]) : null, $s['onboardingSubmitted'] && $s['agreementsSigned']],
        ['Documents held privately', 'Your documents are stored outside the public website and only staff can open them.', $act('Uploaded a document'), (bool) $act('Uploaded a document')],
        ['Verification', 'A credit analyst checks each document.', $c['submitted_for_verification_at'], in_array($c['stage'], ['committee', 'approved', 'declined'], true)],
        ['Credit committee', 'The verified pack goes to the committee and the uploaded files are deleted from the portal.', $sub['submitted_at'] ?? null, (bool) $sub],
        ['Decision', 'The committee records its outcome.', $sub['decided_at'] ?? null, in_array($c['stage'], ['approved', 'declined'], true)],
        ['Closed and deleted', 'Once the capital is deployed or rejected and all parties are satisfied, the engagement is closed and this file is deleted from the portal.', $c['closed_at'] ?? null, !empty($c['closed_at'])],
    ];
    $current = false;
    $out = [];
    foreach ($stages as [$label, $text, $date, $done]) {
        $state = $done ? 'done' : (!$current ? 'current' : 'next');
        if (!$done) $current = true;
        $out[] = ['label' => $label, 'text' => $text, 'date' => $date ?: null, 'state' => $state];
    }
    return $out;
}

/** What the portal holds about this client right now. */
function data_journey_holdings(array $b, ?array $request): array
{
    $c = $b['client'];
    $docs = $b['documents'];
    $sub = $b['submission'];
    $rows = [];
    if ($request) {
        $rows[] = ['Website onboarding form', 'Reference ' . $request['reference'] . ', received ' . fmt_date($request['created_at']), 'Portal database', 'Tshusumetso staff', 'Deleted when the engagement closes'];
    }
    $pack = $b['onboarding'];
    $rows[] = ['Company profile and onboarding pack', $pack ? (($pack['status'] === 'submitted' ? 'Submitted ' . fmt_date($pack['submitted_at']) : 'Draft') . ', last changed ' . fmt_date($pack['updated_at'])) : 'Not started',
        'Portal database', 'You and Tshusumetso staff', $c['stage'] === 'onboarding' ? 'You can change it until you submit for verification' : 'Deleted when the engagement closes'];
    foreach ($b['agreements'] as $a) {
        $rows[] = [AGREEMENTS[$a['agreement_type']]['title'], $a['reference'] . ($a['status'] === 'signed' ? ', signed ' . fmt_date($a['signed_at']) . ' with your name, capacity, email, IP address and browser' : ', not yet signed'),
            'Portal database, with a fingerprint of the signed text', 'You and Tshusumetso staff', 'Kept as the record of the agreement until the engagement closes, then deleted'];
    }
    if ($docs) {
        $rows[] = ['Uploaded documents', count($docs) . ' file' . (count($docs) === 1 ? '' : 's') . ' held now', 'Private storage outside the public website, under random file names', 'Tshusumetso staff only; every opening is logged', 'Deleted from the portal when your pack is released to the credit committee'];
    } elseif ($sub) {
        $rows[] = ['Uploaded documents', 'None held. ' . $sub['purge_summary'] . ' on ' . fmt_date($sub['purge_at']), '—', '—', 'Only the list of document titles is kept, on the committee submission'];
    } else {
        $rows[] = ['Uploaded documents', 'None uploaded yet', 'Private storage outside the public website, under random file names', 'Tshusumetso staff only; every opening is logged', 'Deleted from the portal when your pack is released to the credit committee'];
    }
    if ($sub) {
        $rows[] = ['Credit committee submission', $sub['reference'] . ', ' . (DECISION_LABELS[$sub['status']] ?? $sub['status']), 'Portal database', 'Tshusumetso staff; you see the status', 'Deleted when the engagement closes'];
    }
    $rows[] = ['Your portal account and activity record', 'Sign-in email, name, and ' . (int) db_value('SELECT COUNT(*) FROM activity WHERE client_id = ?', [$c['id']]) . ' recorded actions on this file', 'Portal database', 'You see the actions on your file; administrators see the full log', 'Kept as the audit trail of your file until the engagement closes, then deleted'];
    return $rows;
}

/** Every recorded step for this client, oldest first, with a plain category. */
function data_journey_events(int $clientId, ?array $request): array
{
    $kinds = [
        'Signed' => 'Signed', 'Uploaded' => 'Collected', 'Submitted' => 'Collected', 'Saved onboarding' => 'Collected',
        'Opened a client file' => 'Collected', 'Accepted' => 'Account', 'Signed in' => 'Account', 'Invited' => 'Account',
        'Sent the portal invitation' => 'Account', 'Verified' => 'Reviewed', 'Raised a query' => 'Reviewed', 'Returned a document' => 'Reviewed',
        'Updated a checkpoint' => 'Reviewed', 'Set the particulars' => 'Reviewed', 'Updated the client details' => 'Reviewed',
        'Opened a document' => 'Accessed', 'Removed a document' => 'Deleted', 'Released the pack' => 'Shared and deleted',
        'Recorded a committee decision' => 'Decision', 'Closed the engagement' => 'Decision', 'Reopened' => 'Reviewed',
    ];
    $events = [];
    if ($request) {
        $events[] = ['at' => $request['created_at'], 'kind' => 'Collected', 'action' => 'Website onboarding form received', 'detail' => $request['reference'], 'who' => $request['contact_person']];
    }
    foreach (db_all('SELECT * FROM activity WHERE client_id = ? ORDER BY id', [$clientId]) as $a) {
        $kind = 'Other';
        foreach ($kinds as $prefix => $k) if (str_starts_with($a['action'], $prefix)) { $kind = $k; break; }
        $who = $a['actor_name'] ?: $a['actor_email'];
        if ($a['actor_role'] && $a['actor_role'] !== 'client') $who .= ' (Tshusumetso)';
        $events[] = ['at' => $a['created_at'], 'kind' => $kind, 'action' => $a['action'], 'detail' => $a['detail'], 'who' => $who];
    }
    return $events;
}

function data_journey(int $clientId): array
{
    $b = client_bundle($clientId);
    $request = $b['client']['onboarding_request_id']
        ? db_one('SELECT id, reference, created_at, contact_person FROM onboarding_requests WHERE id = ? AND client_id = ?', [$b['client']['onboarding_request_id'], $clientId])
        : null;
    return $b + [
        'request' => $request,
        'stages' => data_journey_stages($b, $request),
        'holdings' => data_journey_holdings($b, $request),
        'events' => data_journey_events($clientId, $request),
    ];
}

/** A copy of everything the portal holds about this client, as JSON (POPIA right of access). Staff notes are internal. */
function data_journey_export(int $clientId): array
{
    $b = client_bundle($clientId, false);
    $c = $b['client'];
    $request = $c['onboarding_request_id'] ? db_one('SELECT * FROM onboarding_requests WHERE id = ? AND client_id = ?', [$c['onboarding_request_id'], $clientId]) : null;
    if ($request) {
        unset($request['staff_notes'], $request['reviewed_by_email'], $request['ip']);
        foreach (['services', 'countries', 'docs_ready'] as $k) $request[$k] = json_list($request[$k]);
    }
    $user = db_one('SELECT email, full_name, role, created_at, last_login_at, totp_enabled_at FROM users WHERE email = ?', [$c['client_user_email']]);
    return [
        'exported_at' => date('c'),
        'exported_by' => COMPANY['legal_name'] . ' client portal',
        'client_file' => array_intersect_key($c, array_flip(['company_name', 'registration_number', 'client_user_email', 'signatory_name', 'signatory_email', 'signatory_capacity', 'stage', 'gates', 'created_at', 'submitted_for_verification_at', 'closed_at', 'closed_outcome'])),
        'portal_account' => $user,
        'website_onboarding_form' => $request,
        'onboarding_pack' => $b['onboarding'] ? ['status' => $b['onboarding']['status'], 'submitted_at' => $b['onboarding']['submitted_at'], 'data' => $b['onboarding']['data']] : null,
        'agreements' => array_values(array_map(fn($a) => array_diff_key($a, array_flip(['id', 'client_id'])), $b['agreements'])),
        'documents_held' => array_map(fn($d) => array_intersect_key($d, array_flip(['title', 'category', 'file_name', 'file_size', 'sha256', 'status', 'review_notes', 'created_at', 'reviewed_at'])), $b['documents']),
        'credit_committee' => $b['submission'] ? array_intersect_key($b['submission'], array_flip(['reference', 'submitted_at', 'status', 'documents_count', 'purge_summary', 'purge_at', 'decided_at'])) + ['documents_considered' => json_list($b['submission']['documents_summary'])] : null,
        'activity' => array_map(fn($a) => array_intersect_key($a, array_flip(['created_at', 'action', 'detail', 'actor_name', 'actor_role'])), db_all('SELECT * FROM activity WHERE client_id = ? ORDER BY id', [$clientId])),
    ];
}

function send_data_export(array $user, int $clientId): never
{
    $client = find_client($clientId);
    log_activity($clientId, $user, 'Downloaded a copy of the file\'s information');
    $name = 'tshusumetso-data-' . preg_replace('/[^a-z0-9]+/', '-', strtolower($client['company_name'])) . '-' . date('Y-m-d') . '.json';
    header('Content-Type: application/json; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . trim($name, '-') . '"');
    echo json_encode(data_journey_export($clientId), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}
