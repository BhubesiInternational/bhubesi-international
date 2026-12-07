<?php
// Verification and the credit committee: submit for verification, document review, release (with document deletion) and the decision.

declare(strict_types=1);

const DECISION_LABELS = [
    'submitted' => 'Submitted',
    'in_review' => 'In review',
    'approved' => 'Approved',
    'declined' => 'Declined',
    'referred' => 'Referred back',
];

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
