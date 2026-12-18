<?php
/* Accounts: join, confirm email, guardian consent (POPIA, ages 13 to 17), sign in, password reset.
   Under-13s cannot register (decision Q24). Every account starts as a Supporter; other roles are
   requested from My space and approved by the right person (decision Q5). */
declare(strict_types=1);

function auth_page(string $view, array $data, string $title, string $h1, string $lede = ''): void {
  render('auth/' . $view, $data + ['h1' => $h1, 'lede' => $lede], ['title' => $title, 'noindex' => $view !== 'register', 'theme' => 'story']);
}
function safe_after(?string $to, array $u): string {
  $to = (string)$to;
  if (preg_match('#^/(my|admin|branches|marketplace|legends|memorial|people|opportunities|directory)(/[A-Za-z0-9_./?=&%-]*)?$#', $to)) return $to;
  return is_staff($u) ? '/admin' : '/my';
}

function auth_register(array $p): void {
  if (current_user()) redirect('/my');
  $want = ['branch' => 'member', 'exec' => 'branch_exec'][getq('role')] ?? getq('role');
  $err = ''; $v = ['name' => '', 'email' => '', 'dob' => '', 'city' => '', 'club' => '', 'phone' => '', 'g_name' => '', 'g_email' => '', 'g_phone' => '', 'intent' => array_key_exists($want, ROLE_LABELS) ? $want : 'supporter'];
  if (is_post()) {
    foreach ($v as $k => $_) $v[$k] = post($k, 160);
    $v['email'] = norm_email($v['email']); $v['g_email'] = norm_email($v['g_email']);
    $pw = (string)($_POST['pw'] ?? ''); $pw2 = (string)($_POST['pw2'] ?? '');
    $minor = valid_date($v['dob']) && age_on($v['dob']) < ADULT_AGE;
    if (post('website') !== '') $err = 'Something went wrong. Please try again.';
    elseif (!rate_ok('reg:' . client_ip(), 8, 60)) $err = 'Too many sign-ups from this connection. Please try again in an hour.';
    elseif (mb_strlen($v['name']) < 2) $err = 'Enter your full name.';
    elseif (!filter_var($v['email'], FILTER_VALIDATE_EMAIL)) $err = 'Enter a valid email address.';
    elseif (!valid_date($v['dob']) || $v['dob'] > today()) $err = 'Enter your date of birth.';
    elseif (age_on($v['dob']) < MIN_AGE) $err = 'Supporters under ' . MIN_AGE . ' cannot have their own account yet. A parent or guardian can join and tell their branch about you.';
    elseif ($e = password_problem($pw, $pw2)) $err = $e;
    elseif (empty($_POST['popia'])) $err = 'Please agree to how we look after your information.';
    elseif ($minor && (mb_strlen($v['g_name']) < 2 || !filter_var($v['g_email'], FILTER_VALIDATE_EMAIL) || $v['g_phone'] === '')) $err = 'Because you are under 18, add your parent or guardian’s name, email and phone number.';
    elseif ($minor && $v['g_email'] === $v['email']) $err = 'Your parent or guardian needs their own email address.';
    else {
      $existing = user_by_email($v['email']);
      if ($existing && $existing['status'] !== 'unverified') {
        // Never reveal whether an account exists: the inbox owner gets a sign-in hint instead.
        send_mail($v['email'], 'You already have a Football Connection account', "Sawubona,\n\nSomeone tried to create a Football Connection account with this email address. You already have one.\n\nSign in: " . url('sign-in') . "\nForgot your password? " . url('forgot-password') . "\n\nIf this was not you, you can ignore this email.");
      } else {
        $row = ['hash' => password_hash($pw, PASSWORD_DEFAULT), 'name' => $v['name'], 'dob' => $v['dob'], 'city' => $v['city'], 'club' => $v['club'], 'phone' => $v['phone'],
          'status' => 'unverified', 'is_minor' => $minor ? 1 : 0, 'guardian_name' => $minor ? $v['g_name'] : '', 'guardian_email' => $minor ? $v['g_email'] : '', 'guardian_phone' => $minor ? $v['g_phone'] : '',
          'popia_consent_at' => now(), 'updates_opt_in' => empty($_POST['updates']) ? 0 : 1,
          'intent' => array_key_exists($v['intent'], ROLE_LABELS) ? $v['intent'] : 'supporter'];
        if ($existing) { update('users', (int)$existing['id'], $row); $id = (int)$existing['id']; }   // an unconfirmed sign-up is replaced, never duplicated
        else $id = insert('users', $row + ['email' => $v['email'], 'member_code' => new_member_code(), 'created' => now()]);
        ensure_supporter_role($id);
        $t = issue_token('verify', $v['email'], 48 * 60);
        send_mail($v['email'], 'Confirm your Football Connection account', "Sawubona " . first_name($v['name']) . ",\n\nWelcome to Football Connection. Please confirm your email to activate your account (the link works for 48 hours):\n\n" . url('verify?t=' . $t) . "\n\nIf you did not sign up, ignore this email and nothing will happen.");
        log_event('account.registered', $minor ? 'under 18' : '', $v['email']);
      }
      $_SESSION['reg_email'] = $v['email'];
      $_SESSION['intent'] = array_key_exists($v['intent'], ROLE_LABELS) ? $v['intent'] : 'supporter';
      redirect('/check-email');
    }
  }
  render('auth/register', ['err' => $err, 'v' => $v], ['title' => 'Join free', 'desc' => 'Join Football Connection free: your digital membership card, your branch, the supporter marketplace, opportunities and more.', 'theme' => 'story']);
}

function auth_check_email(array $p): void {
  $e = (string)($_SESSION['reg_email'] ?? '');
  if (is_post() && $e !== '') {
    $u = user_by_email($e);
    if ($u && $u['status'] === 'unverified' && rate_ok('resend:' . $e, 3, 60)) {
      $t = issue_token('verify', $e, 48 * 60);
      send_mail($e, 'Confirm your Football Connection account', "Sawubona,\n\nHere is your new link to confirm your email (valid for 48 hours):\n\n" . url('verify?t=' . $t));
    }
    flash('If your account still needs confirming, a new link is on its way.', 'info');
    redirect('/check-email');
  }
  auth_page('check_email', ['e' => $e], 'Check your email', 'Check your <span>email</span>');
}

function auth_verify(array $p): void {
  $t = (string)($_GET['t'] ?? $_POST['t'] ?? '');
  $tok = check_token($t);
  if (!$tok || !in_array($tok['purpose'], ['verify', 'guardian'], true)) { auth_page('expired', ['again' => '/sign-in', 'again_label' => 'Sign in'], 'Link expired', 'This link has <span>expired</span>', 'Links work once and then expire. Sign in to get a new one, or contact ' . PRIVACY_EMAIL . '.'); return; }

  if ($tok['purpose'] === 'verify') {
    $u = user_by_email($tok['email']);
    check_token($t, 'verify', true);
    if (!$u || $u['status'] !== 'unverified') redirect('/sign-in');
    if ((int)$u['is_minor'] === 1 && $u['guardian_consent_at'] === '') {
      update('users', (int)$u['id'], ['status' => 'guardian_pending']);
      send_guardian_request($u);
      log_event('account.email_verified', 'awaiting guardian', $u['email']);
      sign_in(user_by_id((int)$u['id']));
      flash('Email confirmed. We have asked your parent or guardian to approve your account.', 'info');
    } else {
      update('users', (int)$u['id'], ['status' => 'active']);
      log_event('account.email_verified', '', $u['email']);
      sign_in(user_by_id((int)$u['id']));
      flash('Welcome to Football Connection. Your account is active.');
    }
    // Everyone lands on their journey map first; it points to the role request when they chose one.
    unset($_SESSION['intent']);
    redirect('/my?welcome=1');
  }

  // Guardian consent. The token is scoped to this child (#u<id>), so one guardian with two children gets two separate links.
  $u = user_by_id((int)($_GET['u'] ?? $_POST['u'] ?? 0));
  if (!$u || norm_email($u['guardian_email']) !== $tok['email'] || $tok['scope'] !== '#u' . $u['id']) abort(400, 'This approval link does not match an account.');
  if (is_post()) {
    $ok = post('decision', 10) === 'approve';
    check_token($t, 'guardian', true);
    if ($ok) {
      update('users', (int)$u['id'], ['guardian_consent_at' => now(), 'status' => $u['status'] === 'guardian_pending' ? 'active' : $u['status']]);
      log_event('guardian.approved', $u['email'], $tok['email']);
      send_mail($u['email'], 'Your account is approved', "Sawubona " . first_name($u['name']) . ",\n\nYour parent or guardian has approved your Football Connection account. You can now join your branch and use your membership card.\n\n" . url('my'));
    } else {
      update('users', (int)$u['id'], ['status' => 'suspended']);
      log_event('guardian.declined', $u['email'], $tok['email']);
    }
    auth_page('guardian_done', ['ok' => $ok, 'u' => $u], 'Thank you', $ok ? 'Thank you for <span>approving</span>' : 'Account <span>not approved</span>');
    return;
  }
  auth_page('guardian', ['u' => $u, 't' => $t], 'Guardian approval', 'Approve <span>' . h(first_name($u['name'])) . '</span>’s account', 'You are named as their parent or guardian. Please read how we look after their information.');
}
function send_guardian_request(array $u): void {
  $gt = issue_token('guardian', $u['guardian_email'], 14 * 24 * 60, '#u' . $u['id']);
  send_mail($u['guardian_email'], 'Please approve ' . $u['name'] . '’s Football Connection account',
    "Hello " . $u['guardian_name'] . ",\n\n" . $u['name'] . " (born " . fdate($u['dob']) . ") has joined Football Connection, a supporter platform, and named you as their parent or guardian.\n\nBecause they are under 18, the law (POPIA) needs your permission before we process their information. Until you approve, their account stays private and limited.\n\nReview and approve here (valid for 14 days):\n" . url('verify?t=' . $gt . '&u=' . $u['id']) . "\n\nIf you do not know about this, ignore the email and the account will not be activated.\nQuestions: " . PRIVACY_EMAIL . " (Information Officers: " . INFO_OFFICERS . ")");
}

function auth_login(array $p): void {
  if ($u = current_user()) redirect(safe_after($_SESSION['after'] ?? '', $u));
  $err = ''; $email = '';
  if (is_post()) {
    $email = norm_email(post('email', 200)); $pw = (string)($_POST['pw'] ?? '');
    if (is_locked('login:' . $email) || is_locked('ip:' . client_ip())) { $err = 'Too many attempts. Wait ' . LOCKOUT_MINUTES . ' minutes, or reset your password.'; log_event('login.locked', $email, 'visitor'); }
    else {
      $u = user_by_email($email);
      $pwOk = $u && $u['hash'] !== '' && password_verify($pw, $u['hash']);
      $ok = $pwOk && in_array($u['status'], ['active', 'guardian_pending'], true);
      note_attempt('login:' . $email, $ok); note_attempt('ip:' . client_ip(), $ok);
      if ($ok) {
        if (password_needs_rehash($u['hash'], PASSWORD_DEFAULT)) update('users', (int)$u['id'], ['hash' => password_hash($pw, PASSWORD_DEFAULT)]);
        sign_in($u); log_event('login.ok', '', $u['email']);
        $to = $_SESSION['after'] ?? ''; unset($_SESSION['after']);
        redirect(safe_after($to, $u));
      }
      log_event('login.failed', $email, 'visitor');
      if ($pwOk && $u['status'] === 'unverified') { $_SESSION['reg_email'] = $email; $err = 'Please confirm your email first. We can send the link again.'; }
      elseif ($pwOk && $u['status'] === 'suspended') $err = 'This account is switched off. Contact ' . PRIVACY_EMAIL . '.';
      else $err = 'That email and password do not match an active account.';
    }
  }
  auth_page('login', ['err' => $err, 'email' => $email], 'Sign in', 'Welcome <span>back</span>', 'Sign in to your space: your card, your branch, your business and your roles.');
}
function auth_logout(array $p): void { $u = current_user(); if ($u) log_event('logout', '', $u['email']); sign_out(); start_session(); flash('You are signed out. Sala kahle.', 'info'); redirect('/'); }

function auth_forgot(array $p): void {
  $done = false;
  if (is_post()) {
    $email = norm_email(post('email', 200));
    $u = user_by_email($email);
    if ($u && in_array($u['status'], ['active', 'guardian_pending', 'invited'], true) && rate_ok('reset:' . $email, 3, 60)) {
      $purpose = $u['status'] === 'invited' ? 'invite' : 'reset';
      $t = issue_token($purpose, $email, 60);
      send_mail($email, 'Reset your Football Connection password', "Sawubona,\n\nOpen this link within 60 minutes to choose a new password:\n\n" . url('reset-password?t=' . $t) . "\n\nIf you did not ask for this, ignore this email; your password stays the same.");
      log_event('password.reset_requested', '', $email);
    }
    $done = true;
  }
  auth_page('forgot', ['done' => $done], 'Reset password', 'Reset your <span>password</span>');
}

/* Choose a password from an emailed link: password reset, a team invitation, or first owner setup. */
function auth_reset(array $p): void {
  $t = (string)($_GET['t'] ?? $_POST['t'] ?? '');
  $tok = check_token($t);
  if (!$tok || !in_array($tok['purpose'], ['reset', 'invite', 'setup'], true)) { auth_page('expired', ['again' => '/forgot-password', 'again_label' => 'Send a new link'], 'Link expired', 'This link has <span>expired</span>', 'Links work once and then expire. Ask for a new one.'); return; }
  $u = user_by_email($tok['email']);
  if (!$u || in_array($u['status'], ['removed', 'suspended'], true)) { auth_page('expired', ['again' => '/contact', 'again_label' => 'Contact us'], 'Not available', 'Account not <span>available</span>', 'Please contact ' . OWNER_EMAIL . '.'); return; }
  $err = '';
  if (is_post()) {
    $pw = (string)($_POST['pw'] ?? ''); $pw2 = (string)($_POST['pw2'] ?? '');
    if ($e = password_problem($pw, $pw2)) $err = $e;
    elseif ($u['popia_consent_at'] === '' && empty($_POST['popia'])) $err = 'Please agree to how we look after your information.';
    elseif (!check_token($t, $tok['purpose'], true)) $err = 'This link has just been used or has expired.';
    else {
      $fields = [];
      $name = post('name', 120);
      if ($name !== '' && $tok['purpose'] !== 'reset') $fields['name'] = $name;
      if (in_array($u['status'], ['invited', 'unverified'], true)) $fields['status'] = 'active';
      if ($u['member_code'] === '') $fields['member_code'] = new_member_code();
      if ($u['popia_consent_at'] === '') $fields['popia_consent_at'] = now();
      if ($fields) update('users', (int)$u['id'], $fields);
      $u = set_password(user_by_id((int)$u['id']), $pw);
      ensure_supporter_role((int)$u['id']);
      log_event('password.set', $tok['purpose'], $u['email']);
      send_mail($u['email'], 'Your Football Connection password was set', "Sawubona,\n\nThe password for " . $u['email'] . " was just set (" . date('j M Y H:i') . ").\nIf this was not you, contact " . OWNER_EMAIL . " immediately.");
      sign_in($u);
      flash($tok['purpose'] === 'reset' ? 'Password saved. You are signed in.' : 'Welcome. Your account is ready.');
      redirect(is_staff($u) ? '/admin' : '/my');
    }
  }
  $titles = ['reset' => 'Choose a new <span>password</span>', 'invite' => 'Join the <span>team</span>', 'setup' => 'Set up the <span>owner</span> account'];
  auth_page('reset', ['err' => $err, 't' => $t, 'u' => $u, 'purpose' => $tok['purpose']], 'Choose a password', $titles[$tok['purpose']], $tok['purpose'] === 'invite' ? 'You have been invited to help manage Football Connection as ' . (STAFF_LABELS[$u['staff_role']] ?? 'a team member') . '.' : '');
}
