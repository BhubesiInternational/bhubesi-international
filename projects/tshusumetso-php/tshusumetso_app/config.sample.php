<?php
// Copy this file to config.php (same folder) and fill it in. config.php holds secrets: it lives outside
// public_html and is never committed to Git.

return [
    // The public address of the site, without a trailing slash. Used in emails, links and canonical URLs.
    'site_url' => 'https://www.tshusumetso.com',

    // 'production' hides error details from visitors and logs them instead. Use 'development' only locally.
    'environment' => 'production',

    // MySQL database (cPanel → MySQL Databases). Create a database and a user, and give the user ALL PRIVILEGES on it.
    'db' => [
        'host' => 'localhost',
        'port' => 3306,
        'name' => 'cpaneluser_tshusumetso',
        'user' => 'cpaneluser_tsh',
        'pass' => 'change-me',
    ],

    // Email. 'smtp' sends through a real mailbox (recommended: better delivery). 'mail' uses PHP's mail().
    // For Afrihost cPanel mail, create a mailbox such as noreply@tshusumetso.com (cPanel → Email Accounts) and use
    // the "Secure SSL/TLS settings" cPanel shows for it (usually your domain's mail server, port 465, encryption ssl).
    'mail' => [
        'transport' => 'smtp',
        'from_email' => 'noreply@tshusumetso.com',
        'from_name' => 'Tshusumetso',
        'smtp_host' => 'mail.tshusumetso.com',
        'smtp_port' => 465,
        'smtp_encryption' => 'ssl', // 'ssl' (port 465), 'tls' (STARTTLS, port 587) or '' (none, not recommended)
        'smtp_user' => 'noreply@tshusumetso.com',
        'smtp_pass' => 'change-me',
    ],

    // Who is told about new website enquiries and onboarding requests. Several addresses are allowed.
    'notify_emails' => ['info@tshusumetso.com'],

    // A long random string that encrypts two-factor secrets. Set it once and never change it (changing it makes
    // every user set up two-factor sign-in again). Generate it the same way as setup_key below.
    'app_key' => '',

    // A long random string, used once to create the first administrator at /portal/setup.
    // Generate one, for example, at the cPanel Terminal with:  php -r "echo bin2hex(random_bytes(24));"
    // Clear it (set it to '') once the first administrator exists.
    'setup_key' => '',

    // Client portal settings.
    'portal' => [
        // false: clients join by invitation only (sent from Website Inbox or Team). true: anyone may register.
        'allow_self_registration' => false,
        // Two-factor sign-in (authenticator app). Roles listed here must set it up before using the portal.
        'mfa_required_roles' => ['admin', 'credit_analyst'],
        // Largest upload in megabytes. It must also be allowed by PHP (cPanel → MultiPHP INI Editor:
        // upload_max_filesize and post_max_size).
        'max_upload_mb' => 20,
        // Sign out after this many minutes without activity.
        'idle_timeout_minutes' => 30,
    ],
];
