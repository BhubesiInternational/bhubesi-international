<?php
// Every request that is not a real file (an image, stylesheet or script) arrives here: the website pages, the
// website's form and data endpoints, and the client portal. See ../tshusumetso_app/lib/site.php and portal_*.php.

declare(strict_types=1);

// The private application folder sits next to public_html (outside the web root). If you put it elsewhere,
// change this line to its full path, e.g. '/home/youraccount/tshusumetso_app'.
$appDir = dirname(__DIR__) . '/tshusumetso_app';

require $appDir . '/bootstrap.php';

send_security_headers();
$path = request_path();

// The original site's addresses (/about.html, /onboarding-received.html?ref=…) move permanently to clean ones.
if (preg_match('#^/([a-z0-9-]+)\.html$#', $path, $m)) {
    $moved = [
        'index' => '/', 'home' => '/', 'about' => '/about', 'services' => '/services', 'esg-advisory' => '/esg-advisory',
        'markets' => '/markets', 'onboarding' => '/onboarding', 'onboarding-received' => '/onboarding/received',
        'contact' => '/contact', 'thank-you' => '/contact', 'privacy' => '/privacy', 'terms' => '/terms',
    ];
    $query = $_SERVER['QUERY_STRING'] ?? '';
    redirect(($moved[$m[1]] ?? '/') . ($query !== '' ? '?' . $query : ''), 301);
}

if ($path === '/portal' || str_starts_with($path, '/portal/')) {
    portal_dispatch($path);
} else {
    site_dispatch($path);
}
