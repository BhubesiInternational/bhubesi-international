<?php
/* The story: public pages that present what Football Connection does. Their content lives in
   views/pages/*.php; the contact form saves to the enquiries inbox before any email is sent. */
declare(strict_types=1);

const CONTACT_TOPICS = ['general' => 'General question', 'platform' => 'The platform', 'partnership' => 'Partnership', 'media' => 'Media request', 'documentary' => 'The documentary', 'privacy' => 'Privacy or my information'];
const STORY_PAGES = [
  'platform'   => ['The platform', 'How Football Connection works: branches, a supporter marketplace, legends, membership and community services, built in stages with supporters.'],
  'supporters' => ['For supporters', 'What Football Connection does for supporters: one free membership, your branch, your card, opportunities and a community that looks after its own.'],
  'heritage'   => ['Heritage archive', 'The Football Connection heritage archive: supporter stories, memorabilia, photographs, oral histories and the five pillars of club history.'],
  'programmes' => ['Community programmes', 'Football Connection community programmes: food support, heritage and recreation, legends’ academies, healing and recovery, a stokvel network, and youth development.'],
  'events'     => ['Events and initiatives', 'Football Connection events and initiatives: Legends Unite in Diepkloof, the 16 Days of Activism workshops, the GBVF awareness march and Initiative 1: Anoda Mirakle.'],
  'anoda'      => ['Initiative 1: Anoda Mirakle', 'Initiative 1: how supporters of three rival clubs brought Nigerian fan Anoda Mirakle to the Soweto Derby, and what it proved for Football Connection.'],
  'privacy'    => ['Privacy notice', 'How Football Connection handles personal information under POPIA, and how to see, download or delete yours.'],
];

function story(string $view, array $data = []): void {
  [$title, $desc] = STORY_PAGES[$view];
  if (in_array($view, ['events', 'programmes'], true)) $data['pins'] = pins_for($view);
  render('pages/' . $view, $data, ['title' => $title, 'desc' => $desc, 'scripts' => $view === 'anoda' ? [] : []]);
}
function pages_home(array $p): void {
  $figures = platform_figures();
  $videos = array_slice(playable_videos(), 0, 3);
  $pins = pins_for('home');
  render('pages/home', compact('figures', 'videos', 'pins'), ['title' => SITE_NAME, 'desc' => 'Football Connection is a purpose-driven supporter empowerment platform: supporters, branches, businesses, legends and partners, connected. More than just a fan.', 'scripts' => ['africa.js']]);
}
function pages_platform(array $p): void { story('platform'); }
function pages_updates(array $p): void {
  if ($u = current_user()) mark_seen($u, 'updates');
  render('pages/updates', ['pins' => pins_for('updates')], ['title' => 'Updates', 'desc' => 'The latest news, photos and videos from Football Connection, live from our Facebook page.']);
}
function pages_supporters(array $p): void { story('supporters'); }
function pages_heritage(array $p): void { story('heritage'); }
function pages_programmes(array $p): void { story('programmes'); }
function pages_events(array $p): void { story('events'); }
function pages_anoda(array $p): void { story('anoda'); }
function pages_privacy(array $p): void { story('privacy'); }
function pages_thanks(array $p): void { render('pages/thanks', [], ['title' => 'Thank you', 'noindex' => true]); }

/* True when the browser asked for JSON (forms sent in the background by app.js). */
function wants_json(): bool { return str_contains((string)($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json'); }
/* Shared submit path for every public enquiry form: validate, save, then answer as JSON or a page. */
function submit_enquiry(string $kind, array $f, string $view, array $viewData, array $opt): void {
  $f['page'] = $f['page'] ?? path();
  if ($e = enquiry_problem($f)) {
    if (wants_json()) json_out(['ok' => false, 'error' => $e], 422);
    http_response_code(422);
    render($view, $viewData + ['error' => $e, 'f' => $f], $opt);
    return;
  }
  $id = save_enquiry($kind, $f, current_user());
  $ref = 'FC-E' . str_pad((string)$id, 5, '0', STR_PAD_LEFT);
  if (wants_json()) json_out(['ok' => true, 'ref' => $ref, 'message' => 'Thank you. Your message has reached the Football Connection team, and we will reply by email.']);
  $_SESSION['ref'] = $ref;
  redirect('/thank-you');
}
function pages_contact(array $p): void {
  $opt = ['title' => 'Contact', 'desc' => 'Contact Football Connection about the platform, partnerships, media, the documentary or your information.'];
  if (is_post()) {
    $f = ['name' => post('name', 120), 'email' => post('email', 190), 'topic' => post('topic', 40), 'message' => post('message', 4000), 'consent' => post('consent', 2), 'website' => post('website', 50), 'page' => '/contact'];
    $f['topic'] = CONTACT_TOPICS[$f['topic']] ?? 'General question';
    $kind = $f['topic'] === 'Partnership' ? 'partner-submit' : 'contact';
    submit_enquiry($kind, $f, 'pages/contact', [], $opt);
    return;
  }
  render('pages/contact', ['f' => []], $opt);
}

function pages_sitemap(array $p): void {
  $urls = ['/', '/updates', '/platform', '/supporters', '/branches', '/marketplace', '/legends', '/partners', '/memorial', '/heritage', '/programmes', '/events', '/initiatives/anoda-mirakle', '/gallery', '/opportunities', '/directory', '/contact', '/privacy', '/join'];
  foreach (all("SELECT slug FROM branches WHERE status = 'active'") as $r) $urls[] = '/branches/' . $r['slug'];
  foreach (all("SELECT slug, type FROM profiles WHERE status = 'published' AND type IN ('business','legend')") as $r) $urls[] = ($r['type'] === 'business' ? '/marketplace/' : '/legends/') . $r['slug'];
  foreach (all("SELECT slug FROM memorials WHERE status = 'approved'") as $r) $urls[] = '/memorial/' . $r['slug'];
  header('Content-Type: application/xml; charset=utf-8');
  echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
  foreach ($urls as $u) echo '<url><loc>' . h(SITE_URL . $u) . '</loc></url>';
  echo "</urlset>\n";
}
