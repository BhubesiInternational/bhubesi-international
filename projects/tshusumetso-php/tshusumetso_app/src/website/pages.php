<?php
// Website routes: which address shows which page, and the form and data endpoints.

declare(strict_types=1);

const SITE_ASSET_VERSION = '20261206';

/** Page metadata and the original page script each page loads. */
function site_pages(): array
{
    return [
        '/' => ['view' => 'home', 'script' => 'main', 'title' => 'Tshusumetso | Capital, structured to transform Africa',
            'description' => 'Tshusumetso connects global investors and development funders with infrastructure and ESG-aligned projects across Africa, and structures the capital so they get built.'],
        '/about' => ['view' => 'about', 'title' => 'About Tshusumetso | Leadership and company details',
            'description' => 'Meet the leadership of Tshusumetso, who structure capital for infrastructure and ESG-aligned projects across Africa, and see our company details.'],
        '/services' => ['view' => 'services', 'script' => 'services', 'title' => 'Core services | Tshusumetso',
            'description' => 'Boutique advisory that connects global funders with African projects: stakeholder engagement, deal structuring, de-risking, ESG and DFI reporting, and execution to financial close.'],
        '/esg-advisory' => ['view' => 'esg-advisory', 'script' => 'esg', 'title' => 'ESG, Equator Principles and sustainable finance advisory | Tshusumetso',
            'description' => 'Equator Principles, IFC Performance Standards and sustainable finance advisory for banks, developers and corporates, with a live ESG news monitor focused on Africa.'],
        '/markets' => ['view' => 'markets', 'script' => 'markets', 'title' => 'Markets | Tshusumetso',
            'description' => 'Financial headlines and market indicators for infrastructure and ESG-aligned investors in Africa: rand exchange rates, gold, silver and curated news.'],
        '/onboarding' => ['view' => 'onboarding', 'script' => 'onboarding', 'title' => 'Client onboarding | Tshusumetso',
            'description' => 'Complete the Tshusumetso client onboarding form: client information, engagement scope, FICA and KYC documents, terms and sign-off.'],
        '/onboarding/received' => ['view' => 'onboarding-received', 'noindex' => true, 'title' => 'Onboarding received | Tshusumetso',
            'description' => 'Your onboarding form has been received.'],
        '/contact' => ['view' => 'contact', 'script' => 'main', 'title' => 'Contact | Tshusumetso',
            'description' => 'Talk to Tshusumetso about structuring capital for an infrastructure or ESG-aligned project in Africa. Offices in Parktown, Johannesburg.'],
        '/privacy' => ['view' => 'privacy', 'title' => 'Privacy Policy | Tshusumetso',
            'description' => 'How Tshusumetso collects, uses and protects personal information, in line with the Protection of Personal Information Act (POPIA).'],
        '/terms' => ['view' => 'terms', 'title' => 'Website Terms of Use | Tshusumetso',
            'description' => 'The terms that apply to your use of the Tshusumetso website.'],
    ];
}

function site_dispatch(string $path): never
{
    // Form and data endpoints keep the original site's addresses, so the original page scripts work unchanged.
    switch ($path) {
        case '/contact.php':
            if (!is_post()) redirect('/contact', 301);
            handle_enquiry();
        case '/onboarding.php':
            if (!is_post()) redirect('/onboarding', 301);
            handle_onboarding_request();
        case '/markets-data.php':
            feed_response('markets', fn() => build_markets_feed(), 300);
        case '/esg-data.php':
            feed_response('esg', fn() => build_esg_feed(), 180);
    }

    $pages = site_pages();
    if (!isset($pages[$path]) || request_method() !== 'GET' && request_method() !== 'HEAD') {
        abort(404, 'The page you asked for does not exist. It may have moved.');
    }
    $page = $pages[$path];
    $vars = ['path' => $path];
    header('Content-Type: text/html; charset=utf-8');
    header('Cache-Control: ' . (empty($page['noindex']) ? 'public, max-age=300' : 'no-store'));
    echo site_page($page + ['path' => $path, 'body' => view('website/' . $page['view'], $vars)]);
    exit;
}
