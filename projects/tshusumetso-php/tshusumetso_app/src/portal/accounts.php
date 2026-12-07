<?php
// Portal accounts: who is signed in, roles, password hashing, invitations and single-use links.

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
