<?php
/* Owner only: team roles. The owner account (OWNER_EMAIL) cannot be changed here.
   Fix for audit item 6: inviting an email that already has an account never deletes that account. */
declare(strict_types=1);

function admin_team_index(array $p): void {
  $err = null;
  if (is_post()) {
    $act = post('act', 10); $email = norm_email(post('email', 200));
    try {
      if ($email === norm_email(OWNER_EMAIL)) throw new RuntimeException('The owner account cannot be changed here.');
      $role = post('role', 12); if (!in_array($role, ['editor', 'moderator'], true)) $role = 'moderator';
      $x = user_by_email($email);
      if ($act === 'invite') {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) throw new RuntimeException('Enter a valid email address.');
        if ($x && in_array($x['status'], ['removed', 'suspended'], true)) throw new RuntimeException('That account is suspended or removed. Restore it in Members first.');
        if ($x && $x['is_minor']) throw new RuntimeException('Members under 18 cannot join the team.');
        if ($x && in_array($x['status'], ['active', 'guardian_pending'], true)) {
          update('users', (int)$x['id'], ['staff_role' => $role]);
          send_mail($email, 'You have been added to the Football Connection team', "Sawubona " . first_name($x['name']) . ",\n\n" . OWNER_EMAIL . " has given you " . STAFF_LABELS[$role] . " access. Sign in as usual and open Management: " . url('admin'));
          log_event('team.role_set', $email . ' → ' . $role); flash(($x['name'] ?: $email) . ' is now ' . (STAFF_LABELS[$role]) . '.');
        } else {
          // New person, or an account that never confirmed its email: keep the row, give it the role and send a password link.
          if ($x) update('users', (int)$x['id'], ['staff_role' => $role, 'name' => $x['name'] ?: post('name', 120)]);
          else insert('users', ['email' => $email, 'name' => post('name', 120), 'status' => 'invited', 'staff_role' => $role, 'member_code' => new_member_code(), 'created' => now()]);
          $t = issue_token('invite', $email, 72 * 60);
          $ok = send_mail($email, 'You are invited to the Football Connection team', "Sawubona " . first_name(post('name', 120) ?: 'there') . ",\n\n" . OWNER_EMAIL . " has invited you to help run footballconnection.org as " . STAFF_LABELS[$role] . ".\n\nOpen this link within 3 days to choose your password:\n\n" . url('reset-password?t=' . $t));
          log_event('team.invited', $email . ' as ' . $role);
          flash($ok ? 'Invitation emailed to ' . $email . '.' : 'The server could not send the email. Check that PHP mail works on your hosting.', $ok ? 'ok' : 'bad');
        }
      } else {
        if (!$x || $x['staff_role'] === '') throw new RuntimeException('No team member with that email.');
        if ($act === 'change') { update('users', (int)$x['id'], ['staff_role' => $role]); log_event('team.role_set', $email . ' → ' . $role); flash('Role changed.'); }
        if ($act === 'revoke') { update('users', (int)$x['id'], ['staff_role' => '', 'pwv' => (int)$x['pwv'] + 1]); log_event('team.revoked', $email); flash('Team access removed. They keep their member account and have been signed out.'); }
        if ($act === 'resend' && $x['status'] === 'invited') { $t = issue_token('invite', $email, 72 * 60); send_mail($email, 'Your Football Connection team invitation', "Open this link within 3 days to choose your password:\n\n" . url('reset-password?t=' . $t)); log_event('team.invited', $email); flash('Invitation sent again.'); }
      }
      redirect('/admin/team');
    } catch (RuntimeException $e) { $err = $e->getMessage(); }
  }
  $rows = all("SELECT * FROM users WHERE staff_role <> '' ORDER BY staff_role = 'owner' DESC, name");
  admin_render('team', compact('rows', 'err'), 'Team');
}
