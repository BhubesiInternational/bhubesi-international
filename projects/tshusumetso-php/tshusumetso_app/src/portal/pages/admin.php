<?php
// Administrator screens: team and activity log.

declare(strict_types=1);

function page_team(): never
{
    $user = require_admin_user();
    if (is_post()) {
        require_csrf();
        $action = post_str('action', 20);
        attempt(function () use ($action, $user) {
            if ($action === 'invite') {
                $email = normalise_email(post_str('email', 160));
                $name = post_str('full_name', 160);
                $role = post_str('role', 20);
                if (!is_valid_email($email) || $name === '') abort(422, 'Enter a name and a valid email address.');
                if (!in_array($role, ['admin', 'credit_analyst'], true)) abort(422, 'Choose a role.');
                $existing = db_one('SELECT * FROM users WHERE email = ?', [$email]);
                if ($existing && $existing['role'] === 'client') abort(409, 'That address belongs to a client. Use a different address for staff access.');
                $r = invite_user($email, $name, $role, $user);
                if ($r['existing']) abort(409, 'That person already has an active account. Change their role below instead.');
                log_activity(null, $user, 'Invited a team member', $email . ' as ' . ROLE_LABELS[$role]);
                flash($r['sent'] ? 'success' : 'error', $r['sent'] ? "Invitation emailed to {$email}." : 'The account was created, but the email could not be sent. Check the mail settings.');
                return;
            }
            $target = db_one('SELECT * FROM users WHERE id = ?', [(int) post_str('user_id', 12)]);
            if (!$target || $target['role'] === 'client') abort(404, 'Team member not found.');
            if ((int) $target['id'] === (int) $user['id']) abort(409, 'You cannot change your own access. Ask another administrator.');
            $admins = (int) db_value("SELECT COUNT(*) FROM users WHERE role = 'admin' AND status = 'active'");
            $isLastAdmin = $target['role'] === 'admin' && $target['status'] === 'active' && $admins <= 1;
            switch ($action) {
                case 'role':
                    $role = post_str('role', 20);
                    if (!in_array($role, ['admin', 'credit_analyst'], true)) abort(422, 'Choose a role.');
                    if ($isLastAdmin && $role !== 'admin') abort(409, 'There must be at least one administrator.');
                    db_update('users', (int) $target['id'], ['role' => $role]);
                    log_activity(null, $user, 'Changed a team member\'s role', $target['email'] . ' → ' . ROLE_LABELS[$role]);
                    flash('success', 'Role changed.');
                    break;
                case 'disable':
                    if ($isLastAdmin) abort(409, 'There must be at least one administrator.');
                    db_update('users', (int) $target['id'], ['status' => 'disabled']);
                    log_activity(null, $user, 'Switched off a team member\'s access', $target['email']);
                    flash('success', 'Access switched off.');
                    break;
                case 'enable':
                    db_update('users', (int) $target['id'], ['status' => $target['password_hash'] ? 'active' : 'invited']);
                    log_activity(null, $user, 'Restored a team member\'s access', $target['email']);
                    flash('success', 'Access restored.');
                    break;
                case 'reset_mfa':
                    db_run('UPDATE users SET totp_secret = NULL, totp_enabled_at = NULL, totp_last_step = NULL, recovery_codes = NULL WHERE id = ?', [$target['id']]);
                    log_activity(null, $user, 'Reset a team member\'s two-factor sign-in', $target['email']);
                    flash('success', 'Two-factor sign-in reset. They will set it up again at their next sign-in.');
                    break;
            }
        }, '/portal/team');
    }
    portal_page('Team', 'team', $user, view('portal/staff/team', [
        'user' => $user,
        'rows' => db_all("SELECT * FROM users WHERE role IN ('admin','credit_analyst') ORDER BY status = 'disabled', full_name"),
    ]));
}

function page_activity(): never
{
    $user = require_admin_user();
    $per = 100;
    $page = max(1, (int) query_str('page', 6));
    $q = query_str('q', 100);
    $params = [];
    $where = '';
    if ($q !== '') {
        $like = '%' . addcslashes($q, '%_\\') . '%';
        $where = ' WHERE a.actor_email LIKE ? OR a.actor_name LIKE ? OR a.action LIKE ? OR a.detail LIKE ? OR c.company_name LIKE ?';
        $params = [$like, $like, $like, $like, $like];
    }
    $total = (int) db_value('SELECT COUNT(*) FROM activity a LEFT JOIN clients c ON c.id = a.client_id' . $where, $params);
    $rows = db_all('SELECT a.*, c.company_name FROM activity a LEFT JOIN clients c ON c.id = a.client_id' . $where
        . ' ORDER BY a.id DESC LIMIT ' . $per . ' OFFSET ' . (($page - 1) * $per), $params);
    portal_page('Activity log', 'activity', $user, view('portal/staff/activity', [
        'rows' => $rows, 'page' => $page, 'pages' => max(1, (int) ceil($total / $per)), 'total' => $total, 'q' => $q,
    ]));
}
