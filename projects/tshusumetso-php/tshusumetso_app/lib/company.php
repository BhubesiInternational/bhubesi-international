<?php
// The company facts the website repeats: header, footer, contact details, structured data and emails.
// Everything here comes from the published tshusumetso.com site. Change it here and every page follows.

declare(strict_types=1);

const COMPANY = [
    'name' => 'Tshusumetso',
    'tagline' => "Unlocking Africa's Potential",
    'registration' => '2024/704201/07',
    'email' => 'info@tshusumetso.com',
    'creative_email' => 'creative@tshusumetso.com',
    'phone' => '+27817641892',
    'phone_display' => '+27 81 764 1892',
    'address_lines' => ['Suite 5 Kopano on Empire', '30 Wellington Road, Parktown', 'Johannesburg, Gauteng, 2193', 'South Africa'],
    'street' => 'Suite 5 Kopano on Empire, 30 Wellington Road, Parktown',
    'locality' => 'Johannesburg',
    'region' => 'Gauteng',
    'postal_code' => '2193',
    'country' => 'ZA',
];

const TEAM = [
    ['id' => 'princess', 'name' => 'Princess Mmakosi Ndobe', 'short' => 'Princess Ndobe', 'role' => 'Chief Executive Officer',
        'email' => 'princess.ndobe@tshusumetso.com', 'phone' => '+27817641892', 'phone_display' => '+27 81 764 1892'],
    ['id' => 'bryan', 'name' => 'Bryan Kgosana Shuping', 'short' => 'Bryan Shuping', 'role' => 'Director',
        'email' => 'bryan.shuping@tshusumetso.com', 'phone' => '+27824583853', 'phone_display' => '+27 82 458 3853'],
    ['id' => 'sibusiso', 'name' => 'Sibusiso Ethan Ntuli', 'short' => 'Sibusiso Ntuli', 'role' => 'Market Access, Partnerships and Impact Manager',
        'email' => 'sibusiso.ntuli@tshusumetso.com', 'phone' => '+27615450332', 'phone_display' => '+27 61 545 0332'],
];

// Main navigation of the website, in the original order.
const SITE_NAV = [
    ['About', '/about'],
    ['Services', '/services'],
    ['ESG advisory', '/esg-advisory'],
    ['Who we serve', '/#clients'],
    ['Leadership', '/#team'],
    ['Markets', '/markets'],
    ['Contact', '/contact'],
    ['Client onboarding', '/onboarding'],
];

const FOOTER_NAV = [
    ['About', '/about'],
    ['Services', '/services'],
    ['ESG advisory', '/esg-advisory'],
    ['Markets', '/markets'],
    ['Contact', '/contact'],
    ['Client onboarding', '/onboarding'],
    ['Client portal', '/portal'],
    ['Privacy', '/privacy'],
    ['Terms', '/terms'],
];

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
