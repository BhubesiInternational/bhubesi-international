<?php
// The audit trail: every action in the portal is written here, and staff alerts are emailed.

declare(strict_types=1);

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

function notify_staff(string $subject, string $body): void
{
    $to = (array) config('notify_emails', []);
    if ($to) send_mail($to, $subject, $body);
}
