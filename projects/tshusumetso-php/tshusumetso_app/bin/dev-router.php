<?php
// Local development only: `php -S localhost:8090 -t public_html tshusumetso_app/bin/dev-router.php`
// does what public_html/.htaccess does on Afrihost (real files as they are, everything else to index.php).
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$file = $_SERVER['DOCUMENT_ROOT'] . $path;
if ($path !== '/' && is_file($file) && !str_ends_with($path, '.php') && !preg_match('#(^|/)\.#', $path)) return false;
$_SERVER['SCRIPT_NAME'] = '/index.php';
require $_SERVER['DOCUMENT_ROOT'] . '/index.php';
