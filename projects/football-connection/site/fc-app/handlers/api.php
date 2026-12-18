<?php
/* Small JSON endpoints used by the site's scripts. */
declare(strict_types=1);

/* Today's remembrance, for the home page bar and any client that wants it. */
function api_remembrance(array $p): void {
  header('Cache-Control: public, max-age=600');
  $r = remembrance_today();
  json_out(['ok' => true, 'today' => $r ? ['minute' => $r['minute'], 'text' => $r['text'], 'url' => $r['url'], 'names' => array_column($r['items'], 'name')] : null]);
}

/* The request dialogs (app.js FORMS). Every dialog lands in the enquiries inbox first, then by
   email to the desk that owns that kind. Kinds with their own pages are not accepted here. */
const API_ENQUIRY_KINDS = ['join-supporter', 'branch-register', 'branch-update', 'heritage-submit', 'support-request', 'stokvel', 'business-submit', 'opportunity-submit', 'event-submit', 'partner-submit', 'legend-enquiry', 'legend-correction', 'contact'];

function api_enquiry(array $p): void {
  require_once APP_DIR . '/handlers/pages.php';
  $kind = post('kind', 40);
  if (!in_array($kind, API_ENQUIRY_KINDS, true)) $kind = 'contact';
  $f = [];
  foreach ($_POST as $k => $v) {
    if (!is_string($k) || !preg_match('/^[a-z_]{1,40}$/', $k) || in_array($k, ['csrf', 'kind'], true) || count($f) >= 30) continue;
    $f[$k] = is_array($v) ? implode(', ', array_map(fn($x) => mb_substr(trim((string)$x), 0, 200), array_slice($v, 0, 20))) : mb_substr(trim((string)$v), 0, $k === 'message' ? 4000 : 600);
  }
  $f['topic'] = mb_substr($f['topic'] ?? ENQUIRY_KINDS[$kind][0], 0, 120);
  $f['page'] = preg_match('#^/[A-Za-z0-9/_\-]*$#', $f['page'] ?? '') ? $f['page'] : '/';
  if (!isset($f['message']) || $f['message'] === '') $f['message'] = ENQUIRY_KINDS[$kind][0] . ' (details in the form fields)';
  submit_enquiry($kind, $f, 'pages/contact', [], ['title' => 'Contact']);
}
