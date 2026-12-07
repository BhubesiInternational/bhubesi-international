<?php
// Security headers, sessions, CSRF protection and rate limiting.

declare(strict_types=1);

function send_security_headers(): void
{
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('X-Frame-Options: DENY');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=()');
    // Scripts come only from this site. Inline styles are allowed because the original pages use style="...".
    header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; font-src 'self'; connect-src 'self'; frame-ancestors 'none'; base-uri 'self'; form-action 'self'; object-src 'none'");
    if (is_https()) header('Strict-Transport-Security: max-age=31536000');
}

function is_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (int) ($_SERVER['SERVER_PORT'] ?? 0) === 443;
}

/**
 * The portal's session. The public website never starts one, so ordinary visitors get no cookies (as the privacy
 * policy says). Idle sessions end after the configured timeout; every session ends after 12 hours.
 */
function start_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) return;
    session_name('tsh_portal');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => is_https(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.gc_maxlifetime', '43200');
    $dir = STORAGE . '/sessions';
    if (!is_dir($dir)) @mkdir($dir, 0700, true);
    if (is_dir($dir) && is_writable($dir)) session_save_path($dir);
    session_start();

    $now = time();
    $idle = 60 * (int) config('portal.idle_timeout_minutes', 30);
    $started = $_SESSION['started_at'] ?? $now;
    $last = $_SESSION['last_seen'] ?? $now;
    if (($now - $last) > $idle || ($now - $started) > 43200) {
        $hadUser = !empty($_SESSION['uid']);
        session_unset();
        session_regenerate_id(true);
        if ($hadUser) $_SESSION['flash'][] = ['type' => 'info', 'message' => 'You were signed out after a period of inactivity.'];
        $started = $now;
    }
    $_SESSION['started_at'] = $started;
    $_SESSION['last_seen'] = $now;
    rotate_old_input();
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

/** Every portal POST must carry the session's token. */
function require_csrf(): void
{
    $sent = $_POST['_csrf'] ?? '';
    if (!is_string($sent) || empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $sent)) {
        abort(400, 'This form has expired. Please go back, reload the page and try again.');
    }
}

/** Public forms have no session; instead they must come from a page on this site (when the browser says where). */
function require_same_origin(): void
{
    $origin = $_SERVER['HTTP_ORIGIN'] ?? ($_SERVER['HTTP_REFERER'] ?? '');
    if ($origin === '') return;
    $host = parse_url($origin, PHP_URL_HOST);
    $self = $_SERVER['HTTP_HOST'] ?? '';
    $self = preg_replace('/:\d+$/', '', $self);
    if (!$host || strcasecmp($host, $self) !== 0) abort(403, 'This form must be sent from the Tshusumetso website.');
}

/**
 * Allow at most $max events per $seconds for this key. Returns false once the limit is reached.
 * Keys combine an action with an IP address or email, e.g. "login:ip:1.2.3.4".
 */
function rate_limit(string $key, int $max, int $seconds): bool
{
    $hash = hash('sha256', $key);
    $row = db_one('SELECT hits, reset_at FROM rate_limits WHERE bucket = ?', [$hash]);
    $now = time();
    if (!$row || strtotime($row['reset_at']) <= $now) {
        db_run(
            'REPLACE INTO rate_limits (bucket, hits, reset_at) VALUES (?, 1, ?)',
            [$hash, date('Y-m-d H:i:s', $now + $seconds)]
        );
        if (random_int(1, 50) === 1) db_run('DELETE FROM rate_limits WHERE reset_at < NOW()');
        return true;
    }
    if ((int) $row['hits'] >= $max) return false;
    db_run('UPDATE rate_limits SET hits = hits + 1 WHERE bucket = ?', [$hash]);
    return true;
}

function random_token(int $bytes = 32): string
{
    return rtrim(strtr(base64_encode(random_bytes($bytes)), '+/', '-_'), '=');
}

/** A short, readable reference: PREFIX-yymmdd-XXXXX (no 0/O/1/I to avoid misreading). */
function new_reference(string $prefix = 'TSH'): string
{
    $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $code = '';
    for ($i = 0; $i < 5; $i++) $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
    return $prefix . '-' . date('ymd') . '-' . $code;
}
