<?php
// The public website: pages, the contact and onboarding forms, and the live data feeds.
// Page bodies are in views/site/ (taken from the original site); the shell (head, header, footer) is here.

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
    echo site_page($page + ['path' => $path, 'body' => view('site/' . $page['view'], $vars)]);
    exit;
}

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
<meta name="theme-color" content="#06172B">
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
<link rel="preload" href="/assets/fonts/unbounded-latin-600-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="/assets/css/site.css?v=<?= $v ?>">
<link rel="stylesheet" href="/assets/css/site-extra.css?v=<?= $v ?>">
<?php foreach ($jsonLd as $ld): ?>
<script type="application/ld+json"><?= json_encode($ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
<?php endforeach; ?>
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
<header class="wrap top">
  <a class="brand" href="/"><img src="/assets/img/logo.png" alt="Tshusumetso. Unlocking Africa's Potential" width="125" height="34"></a>
  <nav class="nav" aria-label="Main"><?php foreach (SITE_NAV as [$label, $href]): ?><a href="<?= e($href) ?>"><?= e($label) ?></a><?php endforeach; ?><a class="nav-portal" href="/portal">Client portal</a></nav>
  <a class="btn btn-ghost" href="/contact">Talk to us</a>
</header>
<main id="main">
<?= $page['body'] ?>
</main>
<footer>
  <div class="wrap"><span>© <span id="yr"><?= date('Y') ?></span> <?= e(COMPANY['name']) ?>. Registration no. <?= e(COMPANY['registration']) ?></span><span><?php
    echo implode(' · ', array_map(fn($l) => '<a href="' . e($l[1]) . '">' . e($l[0]) . '</a>', FOOTER_NAV)); ?></span></div>
</footer>
<script src="/assets/js/nav.js?v=<?= $v ?>" defer></script>
<?php if (!empty($page['script'])): ?><script src="/assets/js/<?= e($page['script']) ?>.js?v=<?= $v ?>" defer></script>
<?php endif; ?>
</body>
</html>
<?php
    return (string) ob_get_clean();
}

// --- FAQ (home page and contact page) ---------------------------------------------------------------------------
// Every answer restates what the published site already says (onboarding form, engagement terms, privacy policy).

function site_faq(): array
{
    return [
        ['Who do you work with?', 'Two sides of the same deal. Investors and development funders who want African infrastructure and ESG-aligned projects with the risks mapped before capital is committed, and developers, governments and communities who need a partner to structure their project in terms international funders understand.'],
        ['How do I become a client?', 'Complete the client onboarding form. A credit analyst reviews it and may email you a question. Once your form is confirmed, you are invited to the client portal, where you sign the NDA and upload your documents.'],
        ['What documents will you need?', 'Standard FICA and KYC documents. For a company, trust or other entity: registration documents, IDs of directors, trustees or members, beneficial ownership, proof of address, tax and VAT details, a signing authority and a bank confirmation letter. For an individual: ID, proof of address, tax number, proof of source of funds and a bank confirmation letter. Please upload them in the portal rather than sending them by email.'],
        ['How are your fees structured?', 'On a retainer, a success fee or a hybrid of the two, as agreed in your engagement letter. Invoices are payable within 30 days, with VAT at 15% where applicable. The engagement letter sets out milestones, deliverables and the reporting cadence.'],
        ['How do you handle conflicts of interest and confidentiality?', 'All client information is kept confidential and used only for the engagement. We disclose any actual or potential conflict of interest before work begins.'],
        ['Which ESG standards do you work to?', 'We align projects with the IFC Performance Standards, the Equator Principles, the AfDB environmental and social safeguards and other frameworks funders apply, and prepare the impact and DFI reporting that goes with them.'],
        ['How is my personal information protected?', 'We process personal information in line with the Protection of Personal Information Act (POPIA), as our Privacy Policy explains. Client documents are exchanged in the private portal, where access is by invitation only.'],
    ];
}

function faq_json_ld(): array
{
    return [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => array_map(fn($qa) => ['@type' => 'Question', 'name' => $qa[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $qa[1]]], site_faq()),
    ];
}

// --- forms ------------------------------------------------------------------------------------------------------

/**
 * Answers a website form: JSON for the page script ({ok, message, ref}), or a redirect when the browser posted
 * the form without JavaScript.
 */
function form_reply(bool $ok, string $message, string $redirectTo, array $extra = []): never
{
    if (wants_json()) json_out(['ok' => $ok, 'message' => $message] + $extra, $ok ? 200 : 422);
    redirect($redirectTo);
}

function handle_enquiry(): never
{
    require_same_origin();
    $back = in_array(post_str('source_page', 120), ['/', '/contact'], true) ? post_str('source_page', 120) : '/contact';
    $fail = fn(string $msg, int $code = 422) => wants_json()
        ? json_out(['ok' => false, 'message' => $msg], $code)
        : redirect(($back === '/' ? '/' : $back) . '?sent=error#contact');

    // A bot filled the hidden field: answer as if it worked and store nothing.
    if (post_str('website', 200) !== '') form_reply(true, 'Thank you. We will be in touch shortly.', $back . '?sent=ok#contact');
    if (!rate_limit('enquiry:' . client_ip(), 5, 3600)) $fail('Too many enquiries from your connection. Please email ' . COMPANY['email'] . ' instead.', 429);

    $in = [
        'name' => post_str('name', 120),
        'email' => post_str('email', 160),
        'organisation' => post_str('organisation', 160),
        'message' => post_str('message', 5000),
    ];
    $v = (new Validator())
        ->required('name', $in['name'], 'Please tell us your name.')
        ->required('email', $in['email'], 'Please enter your email address.')
        ->email('email', $in['email'])
        ->required('message', $in['message'], 'Please tell us a little about the project.');
    if (!$v->ok()) $fail($v->first());

    $reference = new_reference();
    db_insert('web_enquiries', $in + ['reference' => $reference, 'source_page' => $back, 'status' => 'new', 'ip' => client_ip()]);

    send_mail(
        notify_recipients(),
        "New website enquiry {$reference}: {$in['name']}",
        "A new enquiry arrived through the website.\n\n"
        . "Reference: {$reference}\nName: {$in['name']}\nEmail: {$in['email']}\nOrganisation: " . ($in['organisation'] ?: '-') . "\n\n"
        . "Message:\n{$in['message']}\n\nReply to this email to answer them, and record it in the portal: " . site_url('/portal/inbox?tab=enquiries'),
        $in['email']
    );
    form_reply(true, 'Thank you. We will be in touch shortly.', $back . '?sent=ok#contact', ['ref' => $reference]);
}

const ONBOARDING_ENTITY_TYPES = ['Company', 'Trust', 'Other entity', 'Individual'];
const ONBOARDING_STAGES = ['Idea', 'Feasibility', 'Pre-financial close', 'Operating'];
const ONBOARDING_CURRENCIES = ['ZAR', 'USD', 'EUR', 'GBP', 'Other'];

function handle_onboarding_request(): never
{
    require_same_origin();
    $fail = fn(string $msg, int $code = 422) => wants_json()
        ? json_out(['ok' => false, 'message' => $msg], $code)
        : redirect('/onboarding?error=1');

    if (post_str('website', 200) !== '') {
        form_reply(true, 'Received.', '/onboarding/received', ['ref' => new_reference()]);
    }
    if (!rate_limit('onboarding:' . client_ip(), 5, 3600)) $fail('Too many forms from your connection. Please email ' . COMPANY['email'] . ' instead.', 429);

    $entity = post_str('entity_type', 20);
    $in = [
        'entity_type' => $entity,
        'legal_name' => post_str('legal_name', 160),
        'trading_name' => post_str('trading_name', 160),
        'reg_number' => post_str('reg_number', 60),
        'vat_number' => post_str('vat_number', 40),
        'physical_address' => post_str('physical_address', 400),
        'postal_address' => post_str('postal_address', 400),
        'contact_person' => post_str('contact_person', 120),
        'position' => post_str('position', 120),
        'email' => post_str('email', 160),
        'mobile' => post_str('mobile', 40),
        'website_url' => post_str('website_url', 200),
        'industry' => post_str('industry', 200),
        'referred_by' => post_str('referred_by', 160),
        'services' => post_list('services', 80, 10),
        'project_name' => post_str('project_name', 160),
        'sector' => post_str('sector', 200),
        'sector_other' => post_str('sector_other', 160),
        'project_stage' => post_str('project_stage', 30),
        'funding_amount' => post_str('funding_amount', 40),
        'funding_currency' => post_str('funding_currency', 10) ?: 'ZAR',
        'countries' => post_list('countries', 60, 10),
        'country_other' => post_str('country_other', 160),
        'funders' => post_str('funders', 300),
        'timeline' => post_str('timeline', 160),
        'summary' => post_str('summary', 3000),
        // Only the checklist for the chosen entity type is enabled in the form, so only one of these is sent.
        'docs_ready' => array_merge(post_list('docs_entity', 160, 20), post_list('docs_individual', 160, 20)),
        'terms_ack' => post_str('terms_ack', 10) === 'yes',
        'consent' => post_str('consent', 10) === 'yes',
        'signature_name' => post_str('signature_name', 120),
    ];

    $v = (new Validator())
        ->in('entity_type', $entity, ONBOARDING_ENTITY_TYPES, 'Please choose the type of client.')
        ->required('legal_name', $in['legal_name'], 'Please enter the legal name.')
        ->check('reg_number', $entity === 'Individual' || $in['reg_number'] !== '', 'A registration number is required for a company, trust or other entity.')
        ->required('physical_address', $in['physical_address'], 'Please enter the physical address.')
        ->required('contact_person', $in['contact_person'], 'Please enter the contact person.')
        ->required('email', $in['email'], 'Please enter an email address.')
        ->email('email', $in['email'])
        ->check('mobile', mb_strlen($in['mobile']) >= 5, 'Please enter a mobile number.')
        ->check('services', count($in['services']) > 0, 'Choose at least one service.')
        ->required('project_name', $in['project_name'], 'Please name the project.')
        ->required('sector', $in['sector'], 'Please choose a sector.')
        ->check('sector_other', $in['sector'] !== 'Other / not listed' || $in['sector_other'] !== '', 'Please describe the sector.')
        ->in('project_stage', $in['project_stage'], ONBOARDING_STAGES, 'Please choose the project stage.')
        ->in('funding_currency', $in['funding_currency'], ONBOARDING_CURRENCIES, 'Please choose a currency.')
        ->check('countries', count($in['countries']) > 0, 'Choose at least one country.')
        ->check('country_other', !in_array('Other', $in['countries'], true) || $in['country_other'] !== '', 'Please name the other country.')
        ->check('terms_ack', $in['terms_ack'], 'Please confirm you have read the engagement terms.')
        ->check('consent', $in['consent'], 'Your consent is needed to process the form.')
        ->required('signature_name', $in['signature_name'], 'Please type your name to sign the form.');
    if (!$v->ok()) $fail($v->first());

    $reference = new_reference();
    db_insert('onboarding_requests', $in + [
        'reference' => $reference,
        'signed_date' => date('Y-m-d'), // the server's date is the signature date, as on the original site
        'status' => 'new',
        'ip' => client_ip(),
    ]);

    $lines = [
        "Reference: {$reference}",
        "Client: {$in['legal_name']} ({$entity})" . ($in['reg_number'] ? ", reg. {$in['reg_number']}" : ''),
        "Contact: {$in['contact_person']}" . ($in['position'] ? ", {$in['position']}" : '') . " · {$in['email']} · {$in['mobile']}",
        "Project: {$in['project_name']} · {$in['sector']}" . ($in['sector_other'] ? " ({$in['sector_other']})" : '') . " · {$in['project_stage']}",
        'Funding sought: ' . ($in['funding_amount'] ? "{$in['funding_currency']} {$in['funding_amount']}" : 'not stated'),
        'Countries: ' . implode(', ', $in['countries']) . ($in['country_other'] ? " ({$in['country_other']})" : ''),
        'Services: ' . implode(', ', $in['services']),
    ];
    send_mail(
        notify_recipients(),
        "New onboarding request {$reference}: {$in['legal_name']}",
        "A new client onboarding form arrived through the website.\n\n" . implode("\n", $lines)
        . "\n\nReview it and invite the client to the portal: " . site_url('/portal/inbox'),
        $in['email']
    );
    send_mail(
        $in['email'],
        "We received your onboarding form ({$reference})",
        "Dear {$in['contact_person']},\n\nThank you for choosing Tshusumetso. We have received the onboarding form for {$in['legal_name']}.\n"
        . "Your reference number is {$reference}. Please quote it in any correspondence.\n\n"
        . "What happens next:\n1. Review. A Tshusumetso credit analyst reviews your form and may email you a question.\n"
        . "2. Portal access. Once the analyst confirms your form, you receive an invitation to your private client portal.\n"
        . "3. Documents. In the portal you sign the NDA and upload your verification documents.\n"
        . "4. Verification and decision. Your analyst verifies each document and prepares your application for our credit committee.\n\n"
        . "Please do not email your documents. Upload them in the portal once you have access.\n\n"
        . "Yours sincerely,\nPrincess Ndobe\nChief Executive Officer, Tshusumetso\n" . COMPANY['email'] . ' · ' . COMPANY['phone_display']
    );

    form_reply(true, 'Received.', '/onboarding/received?ref=' . rawurlencode($reference), ['ref' => $reference]);
}

function notify_recipients(): array
{
    $list = config('notify_emails', [COMPANY['email']]);
    return is_array($list) && $list ? $list : [COMPANY['email']];
}

// --- live data feeds --------------------------------------------------------------------------------------------

/** Serve a feed from a file cache; rebuild it when older than $ttl seconds, keep the old copy if a rebuild fails. */
function feed_response(string $name, callable $build, int $ttl): never
{
    $file = STORAGE . "/cache/feed-{$name}.json";
    $age = is_file($file) ? time() - filemtime($file) : PHP_INT_MAX;
    $json = $age < $ttl ? @file_get_contents($file) : false;

    if ($json === false) {
        $lock = fopen($file . '.lock', 'c');
        if ($lock && flock($lock, LOCK_EX | LOCK_NB)) {
            try {
                $data = $build();
                $json = json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
                file_put_contents($file . '.tmp', $json);
                rename($file . '.tmp', $file);
            } catch (Throwable $e) {
                error_log("Feed {$name} failed: " . $e->getMessage());
            } finally {
                flock($lock, LOCK_UN);
            }
        }
        if ($lock) fclose($lock);
        if ($json === false && is_file($file)) $json = file_get_contents($file); // another request is rebuilding
    }
    if (!$json) {
        http_response_code(503);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        exit('{"error":"unavailable"}');
    }
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: public, max-age=60');
    echo $json;
    exit;
}
