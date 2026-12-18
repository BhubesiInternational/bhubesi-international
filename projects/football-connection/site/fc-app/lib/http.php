<?php
/* Football Connection · requests and responses: the router, access guards, page rendering,
   security headers, flashes and errors. */
declare(strict_types=1);

final class Halt extends Exception {}

function fatal(string $msg): never {
  if (!headers_sent()) { http_response_code(500); header('Content-Type: text/plain; charset=utf-8'); }
  echo "Football Connection: setup problem\n\n" . $msg . "\n";
  exit;
}
function is_post(): bool { return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST'; }
function redirect(string $to, int $code = 303): never { header('Location: ' . $to, true, $code); exit; }
function back(string $fallback = '/'): never {
  $r = (string)($_SERVER['HTTP_REFERER'] ?? '');
  $p = parse_url($r);
  redirect(($p && ($p['host'] ?? '') === ($_SERVER['HTTP_HOST'] ?? '') && isset($p['path'])) ? $p['path'] . (isset($p['query']) ? '?' . $p['query'] : '') : $fallback);
}
function flash(?string $msg = null, string $type = 'ok'): ?array {
  if ($msg !== null) { $_SESSION['flash'] = [$type, $msg]; return null; }
  $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f;
}
function json_out($data, int $code = 200): never {
  http_response_code($code); header('Content-Type: application/json; charset=utf-8');
  echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); exit;
}
function path(): string { return '/' . trim((string)parse_url((string)($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH), '/'); }

/* ---------- security headers ---------- */
function send_security_headers(): void {
  if (headers_sent()) return;
  header('X-Frame-Options: DENY');
  header('X-Content-Type-Options: nosniff');
  header('Referrer-Policy: strict-origin-when-cross-origin');
  header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=()');
  header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; media-src 'self'; style-src 'self' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com; script-src 'self'; connect-src 'self'; frame-src https://www.youtube-nocookie.com https://www.facebook.com https://web.facebook.com https://m.facebook.com https://www.tiktok.com; form-action 'self'; frame-ancestors 'none'; base-uri 'self'; object-src 'none'");
  if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') header('Strict-Transport-Security: max-age=31536000');
}

/* ---------- router ---------- */
function dispatch(array $routes, array $redirects): void {
  $p = path(); $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
  // Old addresses (v4 and v5) keep working: links in emails, printed QR cards and search results.
  if (($to = legacy_redirect($p, $redirects)) !== null) redirect($to, 301);
  if ($p !== '/' && str_ends_with((string)parse_url((string)($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH), '/')) redirect($p . (($_SERVER['QUERY_STRING'] ?? '') !== '' ? '?' . $_SERVER['QUERY_STRING'] : ''), 301);
  foreach ($routes as $r) {
    [$methods, $pattern, $handler] = $r; $guard = $r[3] ?? '';
    $rx = '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>[A-Za-z0-9_-]+)', $pattern) . '$#';
    if (!preg_match($rx, $p, $m)) continue;
    if (!in_array($method, explode('|', $methods), true) && !($method === 'HEAD' && str_contains($methods, 'GET'))) continue;
    $params = array_filter($m, 'is_string', ARRAY_FILTER_USE_KEY);
    if ($method === 'POST' && !csrf_ok()) { if (str_contains((string)($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json')) json_out(['ok' => false, 'error' => 'This form has expired. Refresh the page and try again.'], 400); http_response_code(400); render('errors/expired', [], ['title' => 'Form expired', 'noindex' => true]); return; }
    $GLOBALS['ROUTE'] = ['pattern' => $pattern, 'handler' => $handler, 'params' => $params];
    guard($guard);
    [$file, $fn] = explode('.', $handler, 2);
    require_once APP_DIR . '/handlers/' . $file . '.php';
    $fn = str_replace('/', '_', $file) . '_' . $fn;
    $fn($params);
    return;
  }
  abort(404);
}
function legacy_redirect(string $p, array $map): ?string {
  $qs = $_GET;
  if (isset($map[$p])) {
    $to = $map[$p];
    if (is_callable($to)) return $to($qs);
    return $to;
  }
  return null;
}

/* ---------- access guards ----------
   Declared per route in routes.php, so who can open what is visible in one place.
   auth      signed in (an under-18 waiting for guardian approval may sign in, with limits)
   active    signed in with a fully active account
   staff     any team member (editor, moderator, owner)
   staff:x   a team member with role x (the owner always passes)
   owner     info@footballconnection.org only */
function guard(string $g): void {
  if ($g === '') return;
  $u = current_user();
  if (!$u) {
    $_SESSION['after'] = (string)($_SERVER['REQUEST_URI'] ?? '/my');
    if (str_starts_with($g, 'staff') || $g === 'owner') redirect(owner_exists() ? '/sign-in' : '/admin/setup');
    flash('Please sign in to continue.', 'info'); redirect('/sign-in');
  }
  if ($g === 'auth') return;
  if ($g === 'active') { if ($u['status'] !== 'active') deny('Your account is waiting for your parent or guardian to approve it.'); return; }
  if ($g === 'owner') { if (!is_owner($u)) deny('Only the owner can open this page.', true); return; }
  if ($g === 'staff') { if (!is_staff($u)) deny('Team members only.', true); return; }
  if (str_starts_with($g, 'staff:')) { $roles = explode(',', substr($g, 6)); if (!is_staff($u, ...$roles)) deny('This is not part of your team role.', true); return; }
  throw new LogicException('Unknown guard ' . $g);
}
function deny(string $why, bool $admin = false): never {
  http_response_code(403);
  log_event('access.denied', path() . ' · ' . $why);
  render('errors/denied', ['why' => $why], ['title' => 'Not allowed', 'noindex' => true, 'layout' => $admin && is_staff(current_user()) ? 'admin' : 'site']);
  exit;
}
function abort(int $code = 404, string $msg = ''): never {
  http_response_code($code);
  render('errors/' . ($code === 404 ? '404' : 'error'), ['msg' => $msg], ['title' => $code === 404 ? 'Page not found' : 'Something went wrong', 'noindex' => true]);
  exit;
}

/* ---------- rendering ----------
   render('branches/index', $data, ['title' => …, 'theme' => 'branches', 'layout' => 'site'|'admin'|'bare']) */
function render(string $view, array $data = [], array $opt = []): void {
  $file = APP_DIR . '/views/' . $view . '.php';
  if (!is_file($file)) throw new RuntimeException('Missing view ' . $view);
  $GLOBALS['__layout'] = $opt['layout'] ?? 'site';
  $data += ['user' => current_user()];
  $content = (static function (string $__f, array $__d): string { extract($__d, EXTR_SKIP); ob_start(); require $__f; return (string)ob_get_clean(); })($file, $data);
  $layout = $opt['layout'] ?? 'site';
  if ($layout === 'bare') { echo $content; return; }
  $page = $opt + ['title' => SITE_NAME, 'desc' => 'Football Connection: a purpose-driven supporter empowerment platform. More than just a fan.', 'theme' => '', 'nav' => '', 'noindex' => false, 'scripts' => [], 'canonical' => null];
  $user = current_user(); $flash = flash();
  require APP_DIR . '/views/layouts/' . $layout . '.php';
}
/* Small view helpers */
function partial(string $name, array $data = []): void { extract($data, EXTR_SKIP); require APP_DIR . '/views/partials/' . $name . '.php'; }
function asset(string $p): string { $f = PUBLIC_DIR . '/assets/' . $p; return '/assets/' . $p . (is_file($f) ? '?v=' . substr((string)filemtime($f), -6) : ''); }
function media_url(?string $rel): string { return $rel ? '/' . ltrim($rel, '/') : ''; }
function sel($a, $b): string { return (string)$a === (string)$b ? ' selected' : ''; }
function chk($v): string { return $v ? ' checked' : ''; }
function cur(string $prefix): string { $p = path(); return ($p === $prefix || ($prefix !== '/' && str_starts_with($p, $prefix . '/'))) ? ' aria-current="page"' : ''; }
function status_badge(string $s, string $label = ''): string {
  $map = ['approved' => 'ok', 'active' => 'ok', 'published' => 'ok', 'cleared' => 'ok', 'open' => 'ok', 'replied' => 'ok', 'pending' => 'wait', 'submitted' => 'wait', 'in_review' => 'wait', 'nominated' => 'wait', 'new' => 'wait', 'unverified' => 'wait', 'guardian_pending' => 'wait', 'invited' => 'wait', 'draft' => '', 'rejected' => 'no', 'declined' => 'no', 'hidden' => '', 'closed' => '', 'ended' => '', 'removed' => 'no', 'suspended' => 'no', 'paused' => ''];
  return '<span class="pbadge ' . ($map[$s] ?? '') . '">' . h($label ?: ucfirst(str_replace('_', ' ', $s))) . '</span>';
}
function avatar_html(array $p, string $cls = 'pav'): string {
  if (!empty($p['avatar']) && media_exists($p['avatar'])) return '<img class="' . $cls . '" src="' . h(media_url($p['avatar'])) . '" alt="" loading="lazy">';
  return '<span class="' . $cls . ' ini" aria-hidden="true">' . h(initials((string)($p['display_name'] ?? $p['name'] ?? 'FC'))) . '</span>';
}
function err_box(?string $e): string { return $e ? '<div class="pflash bad" role="alert">' . h($e) . '</div>' : ''; }
function hp_field(): string { return '<label class="hp" aria-hidden="true">Leave empty<input name="website" tabindex="-1" autocomplete="off"></label>'; }
