<?php
// Request and response helpers: escaping, redirects, JSON, flash messages and view rendering.

declare(strict_types=1);

final class HttpError extends RuntimeException
{
    public function __construct(public int $status, string $message)
    {
        parent::__construct($message);
    }
}

function abort(int $status, string $message): never
{
    throw new HttpError($status, $message);
}

/** Escape for HTML text and attribute values. Use for every value that did not come from this codebase. */
function e(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function request_method(): string
{
    return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
}

function is_post(): bool
{
    return request_method() === 'POST';
}

/** The request path without query string, always starting with "/" and without a trailing slash (except "/"). */
function request_path(): string
{
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $path = '/' . trim(rawurldecode($path), '/');
    return $path;
}

function wants_json(): bool
{
    return str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');
}

/** A POST field as a trimmed string, cut to $max characters. */
function post_str(string $key, int $max = 1000): string
{
    $value = $_POST[$key] ?? '';
    if (!is_string($value)) return '';
    return mb_substr(trim(str_replace("\0", '', $value)), 0, $max);
}

/** A POST field that is a list (name="x[]"), each item trimmed and cut, at most $items entries. */
function post_list(string $key, int $max = 200, int $items = 30): array
{
    $value = $_POST[$key] ?? [];
    if (!is_array($value)) return [];
    $out = [];
    foreach (array_slice($value, 0, $items) as $item) {
        if (is_string($item) && trim($item) !== '') $out[] = mb_substr(trim($item), 0, $max);
    }
    return $out;
}

function query_str(string $key, int $max = 200): string
{
    $value = $_GET[$key] ?? '';
    return is_string($value) ? mb_substr(trim($value), 0, $max) : '';
}

function redirect(string $to, int $status = 303): never
{
    header('Location: ' . $to, true, $status);
    exit;
}

function json_out(array $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

/** One-time messages shown on the next page (after a redirect). */
function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function take_flashes(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}

/** Keep submitted form values for one redirect, so a form with an error comes back filled in. */
function remember_input(array $values): void
{
    $_SESSION['old'] = $values;
}

function old(string $key, mixed $default = ''): mixed
{
    return $_SESSION['old_now'][$key] ?? $default;
}

function rotate_old_input(): void
{
    $_SESSION['old_now'] = $_SESSION['old'] ?? [];
    unset($_SESSION['old']);
}

/** Render a view file from tshusumetso_app/views with the given variables and return the HTML. */
function view(string $__view, array $__vars = []): string
{
    // Variable names start with __ so a template variable such as $name is never overwritten.
    $__file = APP_ROOT . '/views/' . $__view . '.php';
    if (!is_file($__file)) throw new RuntimeException("View not found: {$__view}");
    extract($__vars, EXTR_SKIP);
    unset($__vars);
    ob_start();
    try {
        include $__file;
    } catch (Throwable $e) {
        ob_end_clean();
        throw $e;
    }
    return (string) ob_get_clean();
}

function client_ip(): string
{
    // Behind Afrihost's LiteSpeed the client address is REMOTE_ADDR. Forwarded headers are not trusted.
    return substr((string) ($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45);
}

function user_agent(): string
{
    return mb_substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 300);
}

function now(): string
{
    return date('Y-m-d H:i:s');
}

function site_url(string $path = ''): string
{
    return rtrim((string) config('site_url'), '/') . $path;
}

/** Format a stored date-time for people: "6 Dec 2026" or "6 Dec 2026, 14:05". */
function fmt_date(?string $value, bool $withTime = false): string
{
    if (!$value) return '';
    $ts = strtotime($value);
    if ($ts === false) return '';
    return date($withTime ? 'j M Y, H:i' : 'j M Y', $ts);
}

function render_error_page(int $status, string $message): never
{
    $title = match ($status) {
        403 => 'Not allowed',
        404 => 'Page not found',
        409, 422 => 'That could not be done',
        429 => 'Too many attempts',
        default => 'Something went wrong',
    };
    if (str_starts_with(request_path(), '/portal') && function_exists('portal_page')) {
        echo portal_bare_page($title, '<div class="p-card"><h1 class="p-h1">' . e($title) . '</h1><p class="p-muted" style="white-space:pre-wrap">' . e($message) . '</p><p><a class="p-btn" href="/portal">Back to the portal</a></p></div>');
        exit;
    }
    echo site_page([
        'title' => $title . ' | Tshusumetso',
        'description' => $message,
        'path' => request_path(),
        'noindex' => true,
        'body' => '<section class="page-hero"><div class="wrap sec-head"><p class="eyebrow">Error ' . $status . '</p><h1>' . e($title) . '</h1><p style="white-space:pre-wrap">' . e($message) . '</p><p><a class="btn btn-ghost" href="/">Back to home</a></p></div></section>',
    ]);
    exit;
}
