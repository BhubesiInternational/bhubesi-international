<?php
// Portal layout, small view helpers and the portal's routes.

declare(strict_types=1);

const PORTAL_ASSET_VERSION = '20261206';

/** Navigation for each role: [path, label, key]. */
function portal_nav(array $user): array
{
    if ($user['role'] === 'client') {
        return [
            ['/portal', 'Overview', 'overview'],
            ['/portal/onboarding', 'Onboarding & NDA', 'onboarding'],
            ['/portal/documents', 'Documents', 'documents'],
            ['/portal/gates', 'Checkpoints', 'gates'],
            ['/portal/submission', 'Submission', 'submission'],
        ];
    }
    $nav = [
        ['/portal', 'Overview', 'overview'],
        ['/portal/inbox', 'Website inbox', 'inbox'],
        ['/portal/clients', 'Clients', 'clients'],
        ['/portal/verification', 'Verification', 'verification'],
        ['/portal/committee', 'Credit committee', 'committee'],
    ];
    if ($user['role'] === 'admin') {
        $nav[] = ['/portal/team', 'Team', 'team'];
        $nav[] = ['/portal/activity', 'Activity log', 'activity'];
    }
    return $nav;
}

function portal_head(string $title): string
{
    $v = PORTAL_ASSET_VERSION;
    return '<!DOCTYPE html><html lang="en-ZA"><head><meta charset="utf-8">'
        . '<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">'
        . '<title>' . e($title) . ' | Tshusumetso portal</title><meta name="robots" content="noindex, nofollow">'
        . '<meta name="theme-color" content="#06172B"><link rel="icon" href="/favicon.ico" sizes="any">'
        . '<link rel="preload" href="/assets/fonts/figtree-latin-400-normal.woff2" as="font" type="font/woff2" crossorigin>'
        . '<link rel="stylesheet" href="/assets/css/portal.css?v=' . $v . '">'
        . '<script src="/assets/js/portal.js?v=' . $v . '" defer></script></head>';
}

function portal_flashes(): string
{
    $html = '';
    foreach (take_flashes() as $f) {
        $type = in_array($f['type'], ['success', 'error', 'info'], true) ? $f['type'] : 'info';
        $html .= '<div class="p-flash p-flash-' . $type . '" role="' . ($type === 'error' ? 'alert' : 'status') . '">' . e($f['message']) . '</div>';
    }
    return $html;
}

/** A signed-in page: sidebar navigation, header with the user's name, flashes and the page body. */
function portal_page(string $title, string $active, array $user, string $body): never
{
    header('Content-Type: text/html; charset=utf-8');
    $links = '';
    foreach (portal_nav($user) as [$href, $label, $key]) {
        $links .= '<a href="' . e($href) . '"' . ($key === $active ? ' class="is-active" aria-current="page"' : '') . '>' . e($label) . '</a>';
    }
    $badge = $user['role'] === 'client' ? '' : '<span class="p-role">' . e(ROLE_LABELS[$user['role']]) . '</span>';
    echo portal_head($title), '<body class="p-body">',
        '<a class="p-skip" href="#main">Skip to content</a>',
        '<header class="p-top"><div class="p-top-in">',
        '<a class="p-brand" href="/portal"><img src="/assets/img/logo.png" alt="" width="32" height="32"><span>Tshusumetso<small>Client portal</small></span></a>',
        '<button class="p-menu" type="button" aria-expanded="false" aria-controls="p-nav">Menu</button>',
        '<div class="p-user"><span class="p-user-name">', e($user['full_name'] ?: $user['email']), '</span>', $badge,
        '<a href="/portal/security"', $active === 'security' ? ' aria-current="page"' : '', '>Security</a>',
        '<form method="post" action="/portal/logout">', csrf_field(), '<button type="submit" class="p-link">Sign out</button></form></div>',
        '</div></header>',
        '<div class="p-shell"><nav class="p-nav" id="p-nav" aria-label="Portal">', $links,
        '<a class="p-nav-site" href="/">← Back to the website</a></nav>',
        '<main class="p-main" id="main"><h1 class="p-h1">', e($title), '</h1>', portal_flashes(), $body, '</main></div>',
        '<footer class="p-foot">', e(COMPANY['name']), ' · <a href="/privacy">Privacy</a> · <a href="mailto:', e(COMPANY['email']), '">', e(COMPANY['email']), '</a></footer>',
        '</body></html>';
    exit;
}

/** Sign-in, invitation and similar pages: one centred card, no navigation. */
function portal_auth_page(string $title, string $body): never
{
    header('Content-Type: text/html; charset=utf-8');
    echo portal_bare_page($title, $body);
    exit;
}

function portal_bare_page(string $title, string $body): string
{
    return portal_head($title) . '<body class="p-body p-auth"><main class="p-auth-main" id="main">'
        . '<a class="p-brand p-brand-lg" href="/"><img src="/assets/img/logo.png" alt="" width="40" height="40"><span>Tshusumetso<small>Client portal</small></span></a>'
        . portal_flashes() . $body
        . '<p class="p-auth-foot"><a href="/">tshusumetso.com</a> · <a href="/privacy">Privacy</a> · <a href="mailto:' . e(COMPANY['email']) . '">' . e(COMPANY['email']) . '</a></p>'
        . '</main></body></html>';
}

// --- helpers used by the portal views ---------------------------------------------------------------------------

function pill(string $text, string $tone = 'neutral'): string
{
    return '<span class="p-pill p-pill-' . e($tone) . '">' . e($text) . '</span>';
}

function stage_pill(string $stage): string
{
    $tone = ['onboarding' => 'info', 'verification' => 'warn', 'committee' => 'violet', 'approved' => 'good', 'declined' => 'bad'][$stage] ?? 'neutral';
    return pill(STAGE_LABELS[$stage] ?? $stage, $tone);
}

function doc_pill(string $status): string
{
    return pill(DOC_STATUS_LABELS[$status] ?? $status, ['pending' => 'warn', 'verified' => 'good', 'rejected' => 'bad'][$status] ?? 'neutral');
}

function gate_pill(string $status): string
{
    return pill(GATE_STATUS_LABELS[$status] ?? $status, ['pending' => 'neutral', 'active' => 'info', 'complete' => 'good'][$status] ?? 'neutral');
}

function decision_pill(string $status): string
{
    return pill(DECISION_LABELS[$status] ?? $status, ['submitted' => 'info', 'in_review' => 'warn', 'approved' => 'good', 'declined' => 'bad', 'referred' => 'violet'][$status] ?? 'neutral');
}

function human_size(int $bytes): string
{
    if ($bytes >= 1048576) return number_format($bytes / 1048576, 1) . ' MB';
    if ($bytes >= 1024) return number_format($bytes / 1024) . ' KB';
    return $bytes . ' B';
}

function select_options(array $options, string $selected): string
{
    $html = '';
    foreach ($options as $value => $label) {
        $value = (string) $value;
        $html .= '<option value="' . e($value) . '"' . ($value === $selected ? ' selected' : '') . '>' . e($label) . '</option>';
    }
    return $html;
}

function empty_state(string $text): string
{
    return '<p class="p-empty">' . e($text) . '</p>';
}

// --- routes -----------------------------------------------------------------------------------------------------

function portal_dispatch(string $path): never
{
    start_session();
    header('Cache-Control: no-store');
    header('X-Robots-Tag: noindex, nofollow');
    $path = rtrim($path, '/') ?: '/portal';

    $routes = [
        '/portal' => 'page_overview',
        '/portal/login' => 'page_login',
        '/portal/mfa' => 'page_mfa_challenge',
        '/portal/logout' => 'page_logout',
        '/portal/invite' => 'page_accept_invite',
        '/portal/forgot' => 'page_forgot_password',
        '/portal/reset' => 'page_reset_password',
        '/portal/register' => 'page_register',
        '/portal/verify' => 'page_verify_email',
        '/portal/setup' => 'page_setup',
        '/portal/security' => 'page_security',
        '/portal/onboarding' => 'page_client_onboarding',
        '/portal/documents' => 'page_client_documents',
        '/portal/gates' => 'page_client_gates',
        '/portal/submission' => 'page_client_submission',
        '/portal/inbox' => 'page_inbox',
        '/portal/clients' => 'page_clients',
        '/portal/verification' => 'page_verification',
        '/portal/committee' => 'page_committee',
        '/portal/team' => 'page_team',
        '/portal/activity' => 'page_activity',
    ];
    if (isset($routes[$path])) $routes[$path]();

    if (preg_match('#^/portal/clients/(\d+)$#', $path, $m)) page_client_file((int) $m[1]);
    if (preg_match('#^/portal/files/(\d+)$#', $path, $m)) page_document_file((int) $m[1]);
    if (preg_match('#^/portal/inbox/(enquiry|request)/(\d+)$#', $path, $m)) page_inbox_item($m[1], (int) $m[2]);

    abort(404, 'The page you asked for does not exist.');
}
