<?php
/* First-time setup. Creates the owner account for OWNER_EMAIL only, by emailing a one-time link
   to that inbox (or with SETUP_CODE in config.php). Closed for good once the owner exists. */
declare(strict_types=1);

function setup_owner_row(): array {
  $o = user_by_email(OWNER_EMAIL);
  if (!$o) { insert('users', ['email' => norm_email(OWNER_EMAIL), 'status' => 'invited', 'staff_role' => 'owner', 'member_code' => new_member_code(), 'created' => now()]); $o = user_by_email(OWNER_EMAIL); }
  elseif ($o['staff_role'] !== 'owner') { update('users', (int)$o['id'], ['staff_role' => 'owner']); $o = user_by_email(OWNER_EMAIL); }
  q("UPDATE users SET staff_role = '' WHERE staff_role = 'owner' AND email <> ?", [norm_email(OWNER_EMAIL)]);
  return $o;
}

function admin_setup_index(array $p): void {
  if (owner_exists()) redirect('/sign-in');
  $sent = false; $err = null;
  if (is_post()) {
    if (post('mode', 10) === 'code' && strlen(SETUP_CODE) >= 20) {
      if (!rate_ok('setup-code:' . client_ip(), 5, 60)) $err = 'Too many attempts. Try again in an hour.';
      elseif (!hash_equals(SETUP_CODE, (string)($_POST['code'] ?? ''))) { $err = 'That setup code is not correct.'; log_event('setup.code_failed', '', 'visitor'); }
      elseif ($e = password_problem((string)($_POST['pw'] ?? ''), (string)($_POST['pw2'] ?? ''))) $err = $e;
      else {
        $o = setup_owner_row();
        update('users', (int)$o['id'], ['status' => 'active', 'popia_consent_at' => now(), 'name' => post('name', 120)]);
        ensure_supporter_role((int)$o['id']);
        $o = set_password(user_by_id((int)$o['id']), (string)$_POST['pw']);
        log_event('setup.owner_created', 'via setup code', OWNER_EMAIL); sign_in($o);
        flash('Owner account created. Now empty SETUP_CODE in fc-app/config.php.'); redirect('/admin');
      }
    } elseif (rate_ok('setup', 1, 2)) {
      setup_owner_row();
      $t = issue_token('setup', OWNER_EMAIL, 60);
      $ok = send_mail(OWNER_EMAIL, 'Set up the Football Connection management system', "Hello,\n\nSomeone asked to set up the Football Connection management system. If it was you, open this link within 60 minutes to choose the owner password:\n\n" . url('reset-password?t=' . $t) . "\n\nIf you did not ask for this, ignore this email; nothing will change.");
      log_event('setup.link_sent', $ok ? 'mail accepted' : 'mail FAILED', 'visitor');
      $sent = true; if (!$ok) $err = 'The server could not send the email. Use SETUP_CODE in fc-app/config.php instead.';
    } else $sent = true;
  }
  admin_render('setup', ['sent' => $sent, 'err' => $err], 'Set up');
}
