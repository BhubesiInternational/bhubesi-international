<?php
// Portal accounts: sign-in, sign-out, invitations, password resets, optional self-registration, two-factor sign-in
// and the one-time creation of the first administrator.
//
// A session is "signed in" only when $_SESSION['uid'] is set, which happens after the password AND, when the account
// has two-factor sign-in, the authenticator code. Staff roles must set up two-factor sign-in before anything else.

declare(strict_types=1);

const ROLE_LABELS = ['client' => 'Client', 'credit_analyst' => 'Credit analyst', 'admin' => 'Administrator'];

function current_user(): ?array
{
    static $cache = null;
    static $loadedFor = null;
    $uid = $_SESSION['uid'] ?? null;
    if (!$uid) return null;
    if ($loadedFor === $uid && $cache) return $cache;
    $user = db_one('SELECT * FROM users WHERE id = ?', [$uid]);
    if (!$user || $user['status'] !== 'active') {
        session_unset();
        return null;
    }
    $loadedFor = $uid;
    return $cache = $user;
}

function is_staff(array $user): bool
{
    return in_array($user['role'], ['admin', 'credit_analyst'], true);
}

function mfa_required(array $user): bool
{
    return in_array($user['role'], (array) config('portal.mfa_required_roles', []), true);
}

/** The signed-in user, or a redirect to the sign-in page that comes back here afterwards. */
function require_user(): array
{
    $user = current_user();
    if (!$user) {
        $_SESSION['return_to'] = $_SERVER['REQUEST_URI'] ?? '/portal';
        redirect('/portal/login');
    }
    // Staff must have two-factor sign-in before using the portal.
    if (mfa_required($user) && !$user['totp_enabled_at'] && !str_starts_with(request_path(), '/portal/security')) {
        flash('info', 'Set up two-factor sign-in to continue. Your role requires it.');
        redirect('/portal/security');
    }
    return $user;
}

function require_staff_user(): array
{
    $user = require_user();
    if (!is_staff($user)) abort(403, 'This area is for Tshusumetso staff.');
    return $user;
}

function require_admin_user(): array
{
    $user = require_user();
    if ($user['role'] !== 'admin') abort(403, 'Only an administrator can do this.');
    return $user;
}

function hash_password(string $password): string
{
    return password_hash($password, defined('PASSWORD_ARGON2ID') ? PASSWORD_ARGON2ID : PASSWORD_DEFAULT);
}

/** Finish signing in: new session id, remember the user, record it. */
function complete_login(array $user): never
{
    session_regenerate_id(true);
    unset($_SESSION['pending_uid'], $_SESSION['pending_at']);
    $_SESSION['uid'] = (int) $user['id'];
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
    db_run('UPDATE users SET failed_logins = 0, locked_until = NULL, last_login_at = NOW() WHERE id = ?', [$user['id']]);
    if (password_needs_rehash((string) $user['password_hash'], defined('PASSWORD_ARGON2ID') ? PASSWORD_ARGON2ID : PASSWORD_DEFAULT)) {
        // The plain password is not available here; it is rehashed on the next password change.
    }
    log_activity(null, $user, 'Signed in');
    $to = $_SESSION['return_to'] ?? '/portal';
    unset($_SESSION['return_to']);
    if (!is_string($to) || !str_starts_with($to, '/portal') || str_starts_with($to, '//')) $to = '/portal';
    redirect($to);
}

// --- sign in / out ----------------------------------------------------------------------------------------------

function page_login(): never
{
    if (current_user()) redirect('/portal');
    $error = '';
    $email = '';
    if (is_post()) {
        require_csrf();
        $email = normalise_email(post_str('email', 160));
        $password = (string) ($_POST['password'] ?? '');
        if (!rate_limit('login:ip:' . client_ip(), 30, 900) || !rate_limit('login:email:' . $email, 10, 900)) {
            $error = 'Too many sign-in attempts. Wait 15 minutes and try again.';
        } else {
            $user = db_one('SELECT * FROM users WHERE email = ?', [$email]);
            $locked = $user && $user['locked_until'] && strtotime($user['locked_until']) > time();
            // Same message and similar timing whether or not the account exists.
            $ok = $user && $user['password_hash'] && password_verify($password, $user['password_hash']);
            if (!$user) password_verify($password, '$2y$10$abcdefghijklmnopqrstuuJQq2iU0VZbPtq5bVd8zZFI6V1wq0R6');
            if ($locked) {
                $error = 'This account is locked for a few minutes after several wrong passwords. Try again later or reset your password.';
            } elseif (!$ok) {
                if ($user) {
                    $fails = (int) $user['failed_logins'] + 1;
                    db_run('UPDATE users SET failed_logins = ?, locked_until = ? WHERE id = ?', [
                        $fails, $fails >= 5 ? date('Y-m-d H:i:s', time() + 900) : null, $user['id'],
                    ]);
                }
                $error = 'That email and password do not match an account.';
            } elseif ($user['status'] === 'disabled') {
                $error = 'This account has been switched off. Contact ' . COMPANY['email'] . ' if you need access.';
            } elseif ($user['status'] !== 'active') {
                $error = 'This account is not active yet. Use the link in your invitation email to finish setting it up.';
            } elseif ($user['totp_enabled_at']) {
                session_regenerate_id(true);
                $_SESSION['pending_uid'] = (int) $user['id'];
                $_SESSION['pending_at'] = time();
                redirect('/portal/mfa');
            } else {
                complete_login($user);
            }
        }
    }
    portal_auth_page('Sign in', view('portal/auth/login', ['error' => $error, 'email' => $email]));
}

function page_mfa_challenge(): never
{
    $uid = $_SESSION['pending_uid'] ?? null;
    if (!$uid || time() - (int) ($_SESSION['pending_at'] ?? 0) > 600) {
        unset($_SESSION['pending_uid'], $_SESSION['pending_at']);
        flash('info', 'Please sign in again.');
        redirect('/portal/login');
    }
    $user = db_one('SELECT * FROM users WHERE id = ? AND status = ?', [$uid, 'active']);
    if (!$user) redirect('/portal/login');
    $error = '';
    if (is_post()) {
        require_csrf();
        $code = post_str('code', 20);
        if (!rate_limit('mfa:' . $uid, 8, 900)) {
            $error = 'Too many attempts. Wait 15 minutes and sign in again.';
        } elseif (preg_match('/^\d{6}$/', preg_replace('/\s/', '', $code))) {
            $secret = decrypt_secret((string) $user['totp_secret']);
            $step = $secret ? totp_verify($secret, $code, $user['totp_last_step'] !== null ? (int) $user['totp_last_step'] : null) : null;
            if ($step !== null) {
                db_run('UPDATE users SET totp_last_step = ? WHERE id = ?', [$step, $uid]);
                complete_login($user);
            }
            $error = 'That code is not right, or has already been used. Check the time on your phone and try the newest code.';
        } else {
            // A recovery code: each works once.
            $codes = json_list($user['recovery_codes']);
            $hash = recovery_hash($code);
            $i = array_search($hash, $codes, true);
            if ($i !== false) {
                array_splice($codes, $i, 1);
                db_run('UPDATE users SET recovery_codes = ? WHERE id = ?', [json_encode($codes), $uid]);
                log_activity(null, $user, 'Signed in with a recovery code', count($codes) . ' left');
                flash('info', 'You signed in with a recovery code. ' . count($codes) . ' remain. Create new ones under Security if you are running low.');
                complete_login($user);
            }
            $error = 'That recovery code is not right, or has already been used.';
        }
    }
    portal_auth_page('Two-factor sign-in', view('portal/auth/mfa', ['error' => $error]));
}

function page_logout(): never
{
    if (is_post()) {
        require_csrf();
        $user = current_user();
        if ($user) log_activity(null, $user, 'Signed out');
        session_unset();
        session_regenerate_id(true);
        flash('success', 'You are signed out.');
    }
    redirect('/portal/login');
}

// --- tokens: invitations, resets, email codes -------------------------------------------------------------------

function create_token(int $userId, string $type, int $ttlSeconds, ?string $plain = null): string
{
    $plain ??= random_token();
    db_run('UPDATE auth_tokens SET used_at = NOW() WHERE user_id = ? AND type = ? AND used_at IS NULL', [$userId, $type]);
    db_insert('auth_tokens', [
        'user_id' => $userId,
        'type' => $type,
        'token_hash' => hash('sha256', $plain),
        'expires_at' => date('Y-m-d H:i:s', time() + $ttlSeconds),
    ]);
    return $plain;
}

function find_token(string $plain, string $type): ?array
{
    if ($plain === '' || strlen($plain) > 100) return null;
    return db_one(
        'SELECT t.*, u.email, u.full_name, u.status AS user_status FROM auth_tokens t JOIN users u ON u.id = t.user_id
         WHERE t.token_hash = ? AND t.type = ? AND t.used_at IS NULL AND t.expires_at > NOW()',
        [hash('sha256', $plain), $type]
    );
}

/**
 * Invite someone (a client from the website inbox, or a colleague from Team). Creates the account if needed and
 * emails a link, valid for 7 days, to choose a password.
 */
function invite_user(string $email, string $fullName, string $role, array $invitedBy): array
{
    $email = normalise_email($email);
    $user = db_one('SELECT * FROM users WHERE email = ?', [$email]);
    if ($user && $user['status'] === 'active') return ['user' => $user, 'sent' => false, 'existing' => true];
    if (!$user) {
        $id = db_insert('users', ['email' => $email, 'full_name' => $fullName, 'role' => $role, 'status' => 'invited']);
        $user = db_one('SELECT * FROM users WHERE id = ?', [$id]);
    } else {
        db_update('users', (int) $user['id'], ['role' => $role, 'full_name' => $fullName ?: $user['full_name'], 'status' => 'invited']);
    }
    $token = create_token((int) $user['id'], 'invite', 7 * 86400);
    $link = site_url('/portal/invite?token=' . rawurlencode($token));
    $who = $invitedBy['full_name'] ?: 'Tshusumetso';
    $intro = $role === 'client'
        ? "{$who} has invited you to the Tshusumetso client portal. There you sign the NDA, upload your verification documents and follow your application to the credit committee."
        : "{$who} has invited you to the Tshusumetso portal as " . strtolower(ROLE_LABELS[$role]) . '.';
    $sent = send_mail(
        $email,
        'Your invitation to the Tshusumetso portal',
        ($fullName ? "Dear {$fullName},\n\n" : "Hello,\n\n") . $intro
        . "\n\nChoose your password here (the link works for 7 days and only once):\n{$link}\n\n"
        . "If you did not expect this email, you can ignore it.\n\nTshusumetso\n" . COMPANY['email']
    );
    return ['user' => $user, 'sent' => $sent, 'existing' => false, 'link' => $link];
}

function page_accept_invite(): never
{
    $plain = query_str('token', 100) ?: post_str('token', 100);
    $token = find_token($plain, 'invite');
    if (!$token) {
        portal_auth_page('Invitation', view('portal/auth/message', [
            'title' => 'This link has expired',
            'text' => 'Invitation links work for 7 days and only once. Ask Tshusumetso to send a new invitation, or reset your password if you have already joined.',
        ]));
    }
    $error = '';
    if (is_post()) {
        require_csrf();
        $name = post_str('full_name', 160);
        $password = (string) ($_POST['password'] ?? '');
        $problem = $name === '' ? 'Please enter your full name.' : (password_problem($password) ?? ($password !== ($_POST['password_confirm'] ?? '') ? 'The two passwords do not match.' : null));
        if ($problem) {
            $error = $problem;
        } else {
            db_run('UPDATE auth_tokens SET used_at = NOW() WHERE id = ?', [$token['id']]);
            db_run(
                "UPDATE users SET full_name = ?, password_hash = ?, status = 'active', email_verified_at = NOW(), password_changed_at = NOW() WHERE id = ?",
                [$name, hash_password($password), $token['user_id']]
            );
            $user = db_one('SELECT * FROM users WHERE id = ?', [$token['user_id']]);
            log_activity(null, $user, 'Accepted the portal invitation');
            if ($user['role'] === 'client') ensure_client_for_user($user);
            complete_login($user);
        }
    }
    portal_auth_page('Welcome', view('portal/auth/invite', ['token' => $plain, 'email' => $token['email'], 'name' => $token['full_name'], 'error' => $error]));
}

function page_forgot_password(): never
{
    $done = false;
    if (is_post()) {
        require_csrf();
        $email = normalise_email(post_str('email', 160));
        if (is_valid_email($email) && rate_limit('reset:ip:' . client_ip(), 10, 3600) && rate_limit('reset:email:' . $email, 3, 3600)) {
            $user = db_one("SELECT * FROM users WHERE email = ? AND status = 'active'", [$email]);
            if ($user) {
                $token = create_token((int) $user['id'], 'reset', 3600);
                send_mail(
                    $email,
                    'Reset your Tshusumetso portal password',
                    "Hello {$user['full_name']},\n\nSomeone asked to reset the password for your Tshusumetso portal account.\n\n"
                    . 'Choose a new password here (the link works for 1 hour and only once):' . "\n" . site_url('/portal/reset?token=' . rawurlencode($token))
                    . "\n\nIf this was not you, ignore this email: your password stays the same.\n\nTshusumetso"
                );
            }
        }
        $done = true; // the same answer whether or not the address has an account
    }
    portal_auth_page('Reset your password', view('portal/auth/forgot', ['done' => $done]));
}

function page_reset_password(): never
{
    $plain = query_str('token', 100) ?: post_str('token', 100);
    $token = find_token($plain, 'reset');
    if (!$token || $token['user_status'] !== 'active') {
        portal_auth_page('Reset your password', view('portal/auth/message', [
            'title' => 'This link has expired',
            'text' => 'Password reset links work for 1 hour and only once.',
            'link' => ['/portal/forgot', 'Send a new link'],
        ]));
    }
    $error = '';
    if (is_post()) {
        require_csrf();
        $password = (string) ($_POST['password'] ?? '');
        $error = password_problem($password) ?? ($password !== ($_POST['password_confirm'] ?? '') ? 'The two passwords do not match.' : '');
        if ($error === '') {
            db_run('UPDATE auth_tokens SET used_at = NOW() WHERE user_id = ? AND type = ? AND used_at IS NULL', [$token['user_id'], 'reset']);
            db_run('UPDATE users SET password_hash = ?, password_changed_at = NOW(), failed_logins = 0, locked_until = NULL WHERE id = ?', [hash_password($password), $token['user_id']]);
            $user = db_one('SELECT * FROM users WHERE id = ?', [$token['user_id']]);
            log_activity(null, $user, 'Reset their password');
            send_mail($user['email'], 'Your portal password was changed', "Hello {$user['full_name']},\n\nThe password for your Tshusumetso portal account was just changed. If this was not you, contact " . COMPANY['email'] . " immediately.\n\nTshusumetso");
            flash('success', 'Your password is changed. Sign in with the new one.');
            redirect('/portal/login');
        }
    }
    portal_auth_page('Choose a new password', view('portal/auth/reset', ['token' => $plain, 'error' => $error]));
}

// --- self-registration (only when portal.allow_self_registration is true) ---------------------------------------

function page_register(): never
{
    if (!config('portal.allow_self_registration', false)) {
        portal_auth_page('Client portal', view('portal/auth/message', [
            'title' => 'Access is by invitation',
            'text' => 'Complete the client onboarding form on our website. Once a credit analyst has reviewed it, we email you an invitation to the portal.',
            'link' => ['/onboarding', 'Start client onboarding'],
        ]));
    }
    $error = '';
    $old = ['full_name' => '', 'email' => ''];
    if (is_post()) {
        require_csrf();
        $old = ['full_name' => post_str('full_name', 160), 'email' => normalise_email(post_str('email', 160))];
        $password = (string) ($_POST['password'] ?? '');
        if (!rate_limit('register:' . client_ip(), 5, 3600)) $error = 'Too many registrations from your connection. Try again later.';
        elseif ($old['full_name'] === '') $error = 'Please enter your full name.';
        elseif (!is_valid_email($old['email'])) $error = 'Please enter a valid email address.';
        elseif ($p = password_problem($password)) $error = $p;
        elseif ($password !== ($_POST['password_confirm'] ?? '')) $error = 'The two passwords do not match.';
        else {
            $existing = db_one('SELECT * FROM users WHERE email = ?', [$old['email']]);
            if ($existing && $existing['status'] === 'active') {
                // Do not reveal that the address is registered; tell the owner by email instead.
                send_mail($old['email'], 'Your Tshusumetso portal account', "Someone tried to register with this address, but you already have an account. Sign in at " . site_url('/portal/login') . " or reset your password there.");
            } else {
                if ($existing) {
                    db_update('users', (int) $existing['id'], ['full_name' => $old['full_name'], 'password_hash' => hash_password($password)]);
                    $id = (int) $existing['id'];
                } else {
                    $id = db_insert('users', ['email' => $old['email'], 'full_name' => $old['full_name'], 'password_hash' => hash_password($password), 'role' => 'client', 'status' => 'invited']);
                }
                $code = (string) random_int(100000, 999999);
                create_token($id, 'verify', 900, $code . ':' . $id);
                send_mail($old['email'], 'Your Tshusumetso verification code', "Your verification code is {$code}.\n\nIt works for 15 minutes. If you did not register, ignore this email.");
            }
            $_SESSION['verify_email'] = $old['email'];
            redirect('/portal/verify');
        }
    }
    portal_auth_page('Create your account', view('portal/auth/register', ['error' => $error, 'old' => $old]));
}

function page_verify_email(): never
{
    $email = $_SESSION['verify_email'] ?? '';
    if (!$email) redirect('/portal/register');
    $error = '';
    if (is_post()) {
        require_csrf();
        $user = db_one('SELECT * FROM users WHERE email = ?', [$email]);
        $code = preg_replace('/\D/', '', post_str('code', 20));
        if (!rate_limit('verify:' . $email, 6, 900)) $error = 'Too many attempts. Register again in 15 minutes for a new code.';
        elseif ($user && $user['status'] === 'invited' && ($token = find_token($code . ':' . $user['id'], 'verify'))) {
            db_run('UPDATE auth_tokens SET used_at = NOW() WHERE id = ?', [$token['id']]);
            db_run("UPDATE users SET status = 'active', email_verified_at = NOW() WHERE id = ?", [$user['id']]);
            unset($_SESSION['verify_email']);
            $user = db_one('SELECT * FROM users WHERE id = ?', [$user['id']]);
            ensure_client_for_user($user, true);
            complete_login($user);
        } else {
            $error = 'That code is not right or has expired.';
        }
    }
    portal_auth_page('Check your email', view('portal/auth/verify', ['email' => $email, 'error' => $error]));
}

// --- first administrator ----------------------------------------------------------------------------------------

function page_setup(): never
{
    $key = (string) config('setup_key', '');
    $hasAdmin = (int) db_value("SELECT COUNT(*) FROM users WHERE role = 'admin'") > 0;
    if ($hasAdmin || strlen($key) < 12) abort(404, 'The page you asked for does not exist.');
    $error = '';
    $old = ['full_name' => '', 'email' => ''];
    if (is_post()) {
        require_csrf();
        $old = ['full_name' => post_str('full_name', 160), 'email' => normalise_email(post_str('email', 160))];
        $password = (string) ($_POST['password'] ?? '');
        if (!rate_limit('setup:' . client_ip(), 10, 3600)) $error = 'Too many attempts.';
        elseif (!hash_equals($key, (string) ($_POST['setup_key'] ?? ''))) $error = 'The setup key is not right. It is in tshusumetso_app/config.php.';
        elseif ($old['full_name'] === '' || !is_valid_email($old['email'])) $error = 'Enter your full name and a valid email address.';
        elseif ($p = password_problem($password)) $error = $p;
        else {
            $existing = db_one('SELECT id FROM users WHERE email = ?', [$old['email']]);
            if ($existing) {
                db_update('users', (int) $existing['id'], ['full_name' => $old['full_name'], 'password_hash' => hash_password($password), 'role' => 'admin', 'status' => 'active', 'email_verified_at' => now()]);
                $id = (int) $existing['id'];
            } else {
                $id = db_insert('users', ['email' => $old['email'], 'full_name' => $old['full_name'], 'password_hash' => hash_password($password), 'role' => 'admin', 'status' => 'active', 'email_verified_at' => now(), 'password_changed_at' => now()]);
            }
            $user = db_one('SELECT * FROM users WHERE id = ?', [$id]);
            log_activity(null, $user, 'Created the first administrator account');
            flash('success', 'Administrator created. Now set up two-factor sign-in, then remove setup_key from config.php.');
            complete_login($user);
        }
    }
    portal_auth_page('Set up the portal', view('portal/auth/setup', ['error' => $error, 'old' => $old]));
}

// --- security: password and two-factor sign-in -----------------------------------------------------------------

function page_security(): never
{
    $user = require_user();
    $newCodes = null;
    if (is_post()) {
        require_csrf();
        $action = post_str('action', 30);
        if ($action === 'password') {
            $current = (string) ($_POST['current_password'] ?? '');
            $password = (string) ($_POST['password'] ?? '');
            if (!password_verify($current, (string) $user['password_hash'])) flash('error', 'Your current password is not right.');
            elseif ($p = password_problem($password)) flash('error', $p);
            elseif ($password !== ($_POST['password_confirm'] ?? '')) flash('error', 'The two new passwords do not match.');
            else {
                db_run('UPDATE users SET password_hash = ?, password_changed_at = NOW() WHERE id = ?', [hash_password($password), $user['id']]);
                session_regenerate_id(true);
                log_activity(null, $user, 'Changed their password');
                flash('success', 'Password changed.');
            }
            redirect('/portal/security');
        }
        if ($action === 'mfa_start') {
            $_SESSION['mfa_setup_secret'] = totp_new_secret();
            redirect('/portal/security#mfa');
        }
        if ($action === 'mfa_confirm') {
            $secret = $_SESSION['mfa_setup_secret'] ?? '';
            $step = $secret ? totp_verify($secret, post_str('code', 10)) : null;
            if ($step === null) {
                flash('error', 'That code is not right. Check that your phone shows the correct time, then enter the newest code.');
                redirect('/portal/security#mfa');
            }
            [$plain, $hashes] = new_recovery_codes();
            db_run('UPDATE users SET totp_secret = ?, totp_enabled_at = NOW(), totp_last_step = ?, recovery_codes = ? WHERE id = ?', [
                encrypt_secret($secret), $step, json_encode($hashes), $user['id'],
            ]);
            unset($_SESSION['mfa_setup_secret']);
            log_activity(null, $user, 'Turned on two-factor sign-in');
            $_SESSION['show_recovery'] = $plain;
            flash('success', 'Two-factor sign-in is on.');
            redirect('/portal/security#recovery');
        }
        if ($action === 'recovery_new' && $user['totp_enabled_at']) {
            [$plain, $hashes] = new_recovery_codes();
            db_run('UPDATE users SET recovery_codes = ? WHERE id = ?', [json_encode($hashes), $user['id']]);
            log_activity(null, $user, 'Created new recovery codes');
            $_SESSION['show_recovery'] = $plain;
            redirect('/portal/security#recovery');
        }
        if ($action === 'mfa_off' && $user['totp_enabled_at']) {
            if (mfa_required($user)) flash('error', 'Your role requires two-factor sign-in, so it cannot be switched off.');
            elseif (!password_verify((string) ($_POST['current_password'] ?? ''), (string) $user['password_hash'])) flash('error', 'Your password is not right.');
            else {
                db_run('UPDATE users SET totp_secret = NULL, totp_enabled_at = NULL, totp_last_step = NULL, recovery_codes = NULL WHERE id = ?', [$user['id']]);
                log_activity(null, $user, 'Turned off two-factor sign-in');
                flash('success', 'Two-factor sign-in is off.');
            }
            redirect('/portal/security');
        }
        redirect('/portal/security');
    }
    $newCodes = $_SESSION['show_recovery'] ?? null;
    unset($_SESSION['show_recovery']);
    $user = db_one('SELECT * FROM users WHERE id = ?', [$user['id']]);
    $setupSecret = $_SESSION['mfa_setup_secret'] ?? null;
    portal_page('Security', 'security', $user, view('portal/security', [
        'user' => $user,
        'setupSecret' => $setupSecret,
        'setupUri' => $setupSecret ? totp_uri($setupSecret, $user['email']) : null,
        'newCodes' => $newCodes,
        'codesLeft' => count(json_list($user['recovery_codes'])),
        'required' => mfa_required($user),
    ]));
}
