<?php
/* Legends (theme: the hall of fame). Football Connection manages each profile on the legend's
   behalf (decision Q12). A profile is public only when it is published AND the legend or family
   approval is recorded (decision Q13). The 46 researched records stay as hidden drafts. */
declare(strict_types=1);

const LEGEND_PUBLIC = "type = 'legend' AND status = 'published' AND approved_by_subject <> ''";

function legends_index(array $p): void {
  $qs = getq('q', 80);
  $params = []; $where = LEGEND_PUBLIC;
  if ($qs !== '') { $where .= ' AND (display_name LIKE ? OR nickname LIKE ? OR position LIKE ?)'; array_push($params, "%$qs%", "%$qs%", "%$qs%"); }
  $rows = all("SELECT * FROM profiles WHERE $where ORDER BY display_name", $params);
  render('legends/index', compact('rows', 'qs'), ['title' => 'Legends', 'theme' => 'legends', 'desc' => 'Football Connection legends: profiles of the players and builders who shaped the game, published with the approval of the legend or their family.']);
}

function legends_show(array $p): void {
  $me = current_user();
  $l = one("SELECT * FROM profiles WHERE slug = ? AND type = 'legend'", [$p['slug']]);
  $public = $l && $l['status'] === 'published' && $l['approved_by_subject'] !== '';
  if (!$l || (!$public && !is_staff($me, 'editor'))) abort(404);
  $err = null; $f = [];
  if (is_post()) {
    require_once APP_DIR . '/handlers/pages.php';
    $f = ['name' => post('name', 120) ?: ($me['name'] ?? ''), 'email' => post('email', 190) ?: ($me['email'] ?? ''), 'phone' => post('phone', 30), 'organisation' => post('organisation', 120),
          'topic' => post('purpose', 60), 'message' => post('message', 3000), 'consent' => post('consent', 2), 'website' => post('website', 50), 'legend' => $l['display_name'], 'event_date' => post('event_date', 20), 'page' => '/legends/' . $l['slug']];
    submit_enquiry('legend-enquiry', $f, 'legends/show', ['l' => $l, 'public' => $public, 'me' => $me], ['title' => $l['display_name'], 'theme' => 'legends']);
    return;
  }
  if ($public && empty($_SESSION['viewed'][$l['id']])) { q('UPDATE profiles SET views = views + 1 WHERE id = ?', [$l['id']]); $_SESSION['viewed'][$l['id']] = 1; }
  $pins = $public ? pins_for('legend', (int)$l['id']) : [];
  render('legends/show', compact('l', 'public', 'me', 'err', 'f', 'pins'), ['title' => $l['display_name'], 'theme' => 'legends', 'noindex' => !$public, 'desc' => $l['display_name'] . ($l['nickname'] ? ' “' . $l['nickname'] . '”' : '') . ': a legend profile on Football Connection.']);
}
