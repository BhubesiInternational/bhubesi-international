<?php
/* Football Connection · front controller. Every page request comes through here.
   The application lives in fc-app/, OUTSIDE this public folder:
     /home/<account>/fc-app        (code, settings, database, private files)
     /home/<account>/public_html   (this folder: only what browsers may download) */
// Local development only (php -S): let the built-in server send real files itself, like .htaccess does live.
if (PHP_SAPI === 'cli-server') {
  $f = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
  if (preg_match('#^/(assets/|media/|manifest\.webmanifest$)#', (string)parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)) && is_file($f) && !preg_match('/\.(php|html?|svg)$/i', $f)) return false;
}
define('PUBLIC_DIR', __DIR__);
$app = null;
foreach ([getenv('FC_APP') ?: '', dirname(__DIR__) . '/fc-app', __DIR__ . '/fc-app'] as $c) {
  if ($c !== '' && is_file($c . '/bootstrap.php')) { $app = $c; break; }
}
if (!$app) { http_response_code(500); header('Content-Type: text/plain'); exit("Football Connection: the fc-app folder was not found next to public_html. See DEPLOY.md, step 2."); }
require $app . '/bootstrap.php';
run_app();
