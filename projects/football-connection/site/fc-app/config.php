<?php
/* Football Connection platform settings.
   This folder (fc-app) lives OUTSIDE public_html, so nothing here can be opened in a browser.
   The owner account is fixed to OWNER_EMAIL. It governs the whole platform. */

const OWNER_EMAIL = 'info@footballconnection.org';
const SITE_NAME   = 'Football Connection';
const SITE_URL    = 'https://footballconnection.org';     // no trailing slash
const MAIL_FROM   = 'no-reply@footballconnection.org';

/* The official Facebook Page. Its timeline is shown on the home and Updates pages. */
const FACEBOOK_PAGE = 'https://www.facebook.com/profile.php?id=61596085895098';

/* POPIA Information Officers (shown on the privacy and data pages) */
const INFO_OFFICERS = 'Princess Ndobe and Sibusiso Ethan Ntuli';
const PRIVACY_EMAIL = 'info@footballconnection.org';

/* Private storage: the database, private uploads and logs. Never inside public_html. */
define('STORAGE_DIR', getenv('FC_STORAGE') ?: __DIR__ . '/storage');
define('DB_FILE',     STORAGE_DIR . '/football-connection.sqlite');
define('PRIVATE_DIR', STORAGE_DIR . '/private');

/* The public web folder (public_html). index.php sets FC_PUBLIC; this is the fallback. */
if (!defined('PUBLIC_DIR')) define('PUBLIC_DIR', dirname(__DIR__) . '/public_html');
define('MEDIA_DIR', PUBLIC_DIR . '/media');

/* Optional fallback if your host cannot send email: a long random code (20+ characters)
   lets the owner password be set on /admin/setup. Clear it once the owner exists. */
const SETUP_CODE = '';

/* Set to true only while testing on a private copy: shows PHP errors on screen. */
const DEBUG = false;

const SESSION_IDLE_MINUTES = 60;
const MAX_FAILED_LOGINS    = 5;
const LOCKOUT_MINUTES      = 15;
const MIN_PASSWORD_LENGTH  = 10;
const MIN_AGE              = 13;   // younger children are not registered on the platform
const ADULT_AGE            = 18;   // under this, a guardian must consent (POPIA section 35)
const SMALL_COUNT          = 5;    // partner figures below this are shown as "fewer than 5" (POPIA)
const MAX_LISTINGS         = 30;   // per business (decision table, page 10)
