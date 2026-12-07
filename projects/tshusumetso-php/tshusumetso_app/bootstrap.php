<?php
// Loads configuration and the application's libraries. Every request starts in public_html/index.php, which
// includes this file. Nothing in this folder is reachable from the web.

declare(strict_types=1);

if (PHP_VERSION_ID < 80100) {
    http_response_code(500);
    exit('Tshusumetso needs PHP 8.1 or later. Choose it in cPanel → MultiPHP Manager.');
}

$missing = array_filter(['pdo_mysql', 'mbstring', 'sodium', 'fileinfo', 'curl'], fn($ext) => !extension_loaded($ext));
if ($missing) {
    http_response_code(500);
    exit('Tshusumetso needs these PHP extensions: ' . implode(', ', $missing) . '. Switch them on in cPanel → Select PHP Version → Extensions.');
}

define('APP_ROOT', __DIR__);
define('STORAGE', APP_ROOT . '/storage');

$configFile = APP_ROOT . '/config.php';
if (!is_file($configFile)) {
    http_response_code(500);
    exit('Configuration missing: copy tshusumetso_app/config.sample.php to tshusumetso_app/config.php and fill it in.');
}
$GLOBALS['CONFIG'] = require $configFile;

/** Read a configuration value by dotted path, e.g. config('db.host'). */
function config(string $path, mixed $default = null): mixed
{
    $value = $GLOBALS['CONFIG'];
    foreach (explode('.', $path) as $key) {
        if (!is_array($value) || !array_key_exists($key, $value)) return $default;
        $value = $value[$key];
    }
    return $value;
}

function is_production(): bool
{
    return config('environment', 'production') !== 'development';
}

date_default_timezone_set('Africa/Johannesburg');
mb_internal_encoding('UTF-8');
ini_set('display_errors', is_production() ? '0' : '1');
foreach (['logs', 'cache', 'uploads', 'sessions'] as $dir) {
    if (!is_dir(STORAGE . '/' . $dir)) @mkdir(STORAGE . '/' . $dir, 0750, true);
}
ini_set('log_errors', '1');
ini_set('error_log', STORAGE . '/logs/php-error.log');
error_reporting(E_ALL);

// Load the code. Order: wording and company details, then shared tools, then the website, then the portal.
// See CODE-MAP.md in the project folder for what each file does.
foreach (['content', 'src/core', 'src/website', 'src/portal', 'src/portal/pages'] as $folder) {
    foreach (glob(APP_ROOT . '/' . $folder . '/*.php') as $file) require $file;
}

set_exception_handler(function (Throwable $e): void {
    $status = $e instanceof HttpError ? $e->status : 500;
    if ($status >= 500) error_log((string) $e);
    if (!headers_sent()) http_response_code($status);
    $message = $e instanceof HttpError ? $e->getMessage() : 'Something went wrong on our side. Please try again, or email ' . COMPANY['email'] . '.';
    if (!is_production() && !($e instanceof HttpError)) $message .= "\n\n" . $e;
    if (wants_json()) {
        json_out(['ok' => false, 'message' => $message], $status);
    }
    render_error_page($status, $message);
});
