<?php
/* Football Connection · application bootstrap. public_html/index.php loads this file. */
declare(strict_types=1);
define('APP_DIR', __DIR__);
require __DIR__ . '/config.php';
date_default_timezone_set('Africa/Johannesburg');
mb_internal_encoding('UTF-8');
error_reporting(E_ALL);
ini_set('display_errors', DEBUG ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', STORAGE_DIR . '/logs/php-errors.log');
require __DIR__ . '/lib/core.php';
require __DIR__ . '/lib/auth.php';
require __DIR__ . '/lib/http.php';
require __DIR__ . '/lib/domain.php';
require __DIR__ . '/lib/admin.php';
require __DIR__ . '/lib/journey.php';
foreach ([STORAGE_DIR, STORAGE_DIR . '/logs', PRIVATE_DIR] as $d) if (!is_dir($d)) @mkdir($d, 0750, true);
foreach (['videos', 'posters', 'avatars', 'memorial'] as $d) if (!is_dir(MEDIA_DIR . '/' . $d)) @mkdir(MEDIA_DIR . '/' . $d, 0755, true);

function run_app(): void {
  send_security_headers();
  start_session();
  set_exception_handler(function (Throwable $e) {
    error_log((string)$e);
    if (!headers_sent()) http_response_code(500);
    try { render('errors/error', ['msg' => DEBUG ? $e->getMessage() : ''], ['title' => 'Something went wrong', 'noindex' => true]); }
    catch (Throwable $e2) { echo 'Something went wrong. Please try again, or contact info@footballconnection.org.'; }
  });
  dispatch(require __DIR__ . '/routes.php', require __DIR__ . '/redirects.php');
}
