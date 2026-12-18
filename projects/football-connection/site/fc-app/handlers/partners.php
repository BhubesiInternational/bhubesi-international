<?php
/* Partners (theme: the boardroom). Public story, live combined figures, and an enquiry form that
   lands in the owner's inbox. Partner accounts are approved by the owner (decision Q7). */
declare(strict_types=1);

const PARTNER_TYPES = ['Club or supporter structure', 'Government or public programme', 'Legend, academy or NPO', 'Commercial sponsor', 'Technology or media', 'Funder or investor', 'Something else'];

function partners_index(array $p): void {
  $opt = ['title' => 'Partners', 'theme' => 'partners', 'desc' => 'Partner with Football Connection: supporter structures, government programmes, legends and NPOs, sponsors, and technology and media partners.'];
  $figures = platform_figures();
  if (is_post()) {
    require_once APP_DIR . '/handlers/pages.php';
    $f = ['name' => post('name', 120), 'email' => post('email', 190), 'organisation' => post('organisation', 120), 'phone' => post('phone', 30), 'topic' => in_array(post('topic', 60), PARTNER_TYPES, true) ? post('topic', 60) : 'Something else', 'message' => post('message', 4000), 'consent' => post('consent', 2), 'website' => post('website', 50), 'page' => '/partners'];
    submit_enquiry('partner-submit', $f, 'partners/index', ['figures' => $figures], $opt);
    return;
  }
  render('partners/index', ['figures' => $figures, 'f' => []], $opt);
}
