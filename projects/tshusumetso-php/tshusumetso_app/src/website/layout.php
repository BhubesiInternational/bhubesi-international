<?php
// The website's page frame (head, header, footer) and structured data for search engines.

declare(strict_types=1);

/** The website shell: head, header, the page body, footer and the page's scripts. */
function site_page(array $page): string
{
    $path = $page['path'] ?? '/';
    $url = site_url($path === '/' ? '/' : $path);
    $title = $page['title'];
    $desc = $page['description'] ?? '';
    $v = SITE_ASSET_VERSION;
    $jsonLd = [];
    if ($path === '/') {
        $jsonLd[] = organization_json_ld();
        $jsonLd[] = faq_json_ld();
    }
    if ($path === '/contact') $jsonLd[] = faq_json_ld();

    ob_start(); ?>
<!DOCTYPE html>
<html lang="en-ZA">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<?php if (!empty($page['noindex'])): ?><meta name="robots" content="noindex">
<?php endif; ?>
<link rel="canonical" href="<?= e($url) ?>">
<meta name="theme-color" content="#0B1F33">
<link rel="icon" href="/favicon.ico" sizes="any">
<link rel="icon" type="image/png" sizes="32x32" href="/assets/img/favicon-32.png">
<link rel="apple-touch-icon" href="/assets/img/apple-touch-icon.png">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Tshusumetso">
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<meta property="og:url" content="<?= e($url) ?>">
<meta property="og:image" content="<?= e(site_url('/assets/img/og-image.jpg')) ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:locale" content="en_ZA">
<meta name="twitter:card" content="summary_large_image">
<link rel="preload" href="/assets/fonts/figtree-latin-400-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/assets/fonts/source-serif-4-latin-600-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="/assets/css/site.css?v=<?= $v ?>">
<?php foreach ($jsonLd as $ld): ?>
<script type="application/ld+json"><?= json_encode($ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
<?php endforeach; ?>
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
<div class="masthead">
<header class="wrap top">
  <a class="brand" href="/"><img src="/assets/img/logo.png" alt="Tshusumetso. Unlocking Africa's Potential" width="125" height="34"></a>
  <nav class="nav" aria-label="Main"><?php foreach (SITE_NAV as [$label, $href]): ?><a href="<?= e($href) ?>"><?= e($label) ?></a><?php endforeach; ?><a class="nav-portal" href="/portal">Client portal</a></nav>
  <a class="btn btn-primary" href="/onboarding">Start onboarding</a>
</header>
</div>
<main id="main">
<?= $page['body'] ?>
</main>
<footer class="site-foot">
  <div class="wrap">
    <div class="foot-grid">
      <div>
        <img src="/assets/img/logo.png" alt="Tshusumetso" width="117" height="32" loading="lazy">
        <p>Advisory and finance syndication for infrastructure and ESG-aligned projects across Africa.</p>
      </div>
      <div>
        <h2>Visit</h2>
        <p><?= implode('<br>', array_map('e', COMPANY['address_lines'])) ?></p>
        <p>Meetings by appointment.</p>
      </div>
      <div>
        <h2>Contact</h2>
        <p><a href="mailto:<?= e(COMPANY['email']) ?>"><?= e(COMPANY['email']) ?></a></p>
        <p><a href="tel:<?= e(COMPANY['phone']) ?>"><?= e(COMPANY['phone_display']) ?></a></p>
      </div>
      <div>
        <h2>Site</h2>
        <ul><?php foreach (FOOTER_NAV as [$label, $href]): ?><li><a href="<?= e($href) ?>"><?= e($label) ?></a></li><?php endforeach; ?></ul>
      </div>
    </div>
    <div class="foot-base"><span>© <span id="yr"><?= date('Y') ?></span> <?= e(COMPANY['legal_name']) ?>. Registration no. <?= e(COMPANY['registration']) ?>.</span><span>Personal information is processed under POPIA. See our <a href="/privacy">Privacy Policy</a>.</span></div>
  </div>
</footer>
<script src="/assets/js/nav.js?v=<?= $v ?>" defer></script>
<script src="/assets/js/motion.js?v=<?= $v ?>" defer></script>
<?php if (!empty($page['script'])): ?><script src="/assets/js/<?= e($page['script']) ?>.js?v=<?= $v ?>" defer></script>
<?php endif; ?>
</body>
</html>
<?php
    return (string) ob_get_clean();
}

// Every answer restates what the published site already says (onboarding form, engagement terms, privacy policy).

function faq_json_ld(): array
{
    return [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => array_map(fn($qa) => ['@type' => 'Question', 'name' => $qa[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $qa[1]]], site_faq()),
    ];
}

/** schema.org FinancialService, as the original home page published it. */
function organization_json_ld(): array
{
    $url = site_url();
    return [
        '@context' => 'https://schema.org',
        '@type' => 'FinancialService',
        'name' => COMPANY['name'],
        'url' => $url . '/',
        'logo' => $url . '/assets/img/logo.png',
        'image' => $url . '/assets/img/og-image.jpg',
        'email' => COMPANY['email'],
        'telephone' => COMPANY['phone'],
        'slogan' => COMPANY['tagline'],
        'contactPoint' => [[
            '@type' => 'ContactPoint',
            'contactType' => 'customer service',
            'email' => COMPANY['email'],
            'telephone' => COMPANY['phone'],
            'areaServed' => 'ZA',
            'availableLanguage' => 'English',
        ]],
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => COMPANY['street'],
            'addressLocality' => COMPANY['locality'],
            'addressRegion' => COMPANY['region'],
            'postalCode' => COMPANY['postal_code'],
            'addressCountry' => COMPANY['country'],
        ],
        'areaServed' => 'Africa',
    ];
}
