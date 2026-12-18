<?php
/* Football Connection · shared queries used by more than one section. */
declare(strict_types=1);

/* Today's remembrance (Q22): every approved tribute on its anniversary, and the minute of
   silence for the 43 supporters of Ellis Park every 11 April. */
function remembrance_today(): ?array {
  static $r = false; if ($r !== false) return $r;
  $md = date('m-d');
  try { $rows = all("SELECT slug, name, kind, passed, passed_text FROM memorials WHERE status = 'approved' AND passed <> '' AND substr(passed, 6, 5) = ? ORDER BY kind = 'collective' DESC, name", [$md]); }
  catch (Throwable $e) { return $r = null; }
  $minute = $md === '04-11';
  if (!$rows && !$minute) return $r = null;
  $text = $minute ? 'Today we remember the 43 supporters lost at Ellis Park on 11 April 2001. Please join us in a minute of silence.'
    : 'Today we remember ' . implode(', ', array_column($rows, 'name')) . '.';
  $url = $minute ? '/memorial/ellis-park-2001' : '/memorial/' . $rows[0]['slug'];
  return $r = ['minute' => $minute, 'items' => $rows, 'text' => $text, 'url' => $url];
}

/* Platform figures. Public and partner views pass them through safe_count(). */
function platform_figures(): array {
  $n = fn(string $sql, array $p = []) => (int)val($sql, $p);
  return [
    'members'    => $n("SELECT COUNT(*) FROM users WHERE status = 'active'"),
    'branches'   => $n("SELECT COUNT(*) FROM branches WHERE status = 'active'"),
    'memberships'=> $n("SELECT COUNT(*) FROM roles WHERE role IN ('member','branch_exec') AND status = 'approved'"),
    'businesses' => $n("SELECT COUNT(*) FROM profiles WHERE type = 'business' AND status = 'published'"),
    'listings'   => $n("SELECT COUNT(*) FROM listings l JOIN profiles p ON p.id = l.profile_id WHERE l.status = 'active' AND p.status = 'published'"),
    'quotes'     => $n('SELECT COUNT(*) FROM quotes'),
    'events'     => $n("SELECT COUNT(*) FROM branch_posts WHERE kind = 'event'"),
    'opps'       => $n("SELECT COUNT(*) FROM opportunities WHERE status <> 'removed'"),
    'legends'    => $n("SELECT COUNT(*) FROM profiles WHERE type = 'legend' AND status = 'published'"),
    'youth'      => $n("SELECT COUNT(*) FROM users WHERE status = 'active' AND dob <> '' AND dob > ?", [date('Y-m-d', strtotime('-36 years'))]),
  ];
}

/* Gallery: only videos that can actually play. A file video whose MP4 is missing from the
   server is left out, so visitors never meet a broken player (audit item 1). */
function playable_videos(): array {
  $out = [];
  foreach (all('SELECT * FROM videos WHERE published = 1 ORDER BY featured DESC, sort, id') as $v) {
    $v['embed'] = video_embed($v);
    $v['ok'] = $v['source'] === 'file' ? media_exists($v['file']) : $v['embed'] !== '';
    $v['poster_ok'] = media_exists($v['poster']);
    if ($v['ok']) $out[] = $v;
  }
  return $out;
}
function video_embed(array $v): string {
  $u = (string)$v['url'];
  if (preg_match('#(?:youtube\.com/(?:watch\?v=|shorts/|embed/|live/)|youtu\.be/)([\w-]{6,})#i', $u, $m)) return 'https://www.youtube-nocookie.com/embed/' . $m[1] . '?rel=0';
  if (preg_match('#^https://(www\.|m\.)?(facebook\.com|fb\.watch)/#i', $u)) return 'https://www.facebook.com/plugins/video.php?href=' . rawurlencode($u) . '&show_text=false';
  return '';
}

/* Enquiry forms: save first, then email the desk. Nothing is lost if email fails (audit item 2). */
function save_enquiry(string $kind, array $f, ?array $u = null): int {
  if (!isset(ENQUIRY_KINDS[$kind])) $kind = 'contact';
  $core = ['name', 'email', 'phone', 'organisation', 'topic', 'message'];
  $row = ['kind' => $kind, 'created' => now(), 'ip' => client_ip(), 'page' => mb_substr((string)($f['page'] ?? ''), 0, 120), 'user_id' => $u['id'] ?? null, 'consent_at' => now()];
  foreach ($core as $k) $row[$k] = mb_substr(trim((string)($f[$k] ?? '')), 0, $k === 'message' ? 4000 : 200);
  $extra = array_diff_key($f, array_flip([...$core, 'page', 'csrf', 'website', 'consent', 'form', 'kind']));
  $extra = array_map(fn($v) => mb_substr(trim((string)(is_array($v) ? implode(', ', $v) : $v)), 0, 600), $extra);
  $row['fields'] = json_encode(array_filter($extra, fn($v) => $v !== ''), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
  $id = insert('enquiries', $row);
  [$label, $desk] = ENQUIRY_KINDS[$kind];
  $body = $label . "\n\nFrom: " . $row['name'] . ' <' . $row['email'] . '>' . ($row['phone'] ? ' · ' . $row['phone'] : '') . ($row['organisation'] ? "\nOrganisation: " . $row['organisation'] : '') . "\n\n" . $row['message'];
  foreach (json_decode($row['fields'], true) ?: [] as $k => $v) $body .= "\n" . ucfirst(str_replace('_', ' ', (string)$k)) . ': ' . $v;
  $body .= "\n\nOpen in the enquiries inbox: " . url('admin/enquiries/' . $id);
  notify_staff('New enquiry: ' . $label, $body, $desk);
  if (filter_var($row['email'], FILTER_VALIDATE_EMAIL)) send_mail($row['email'], 'We received your message', "Sawubona " . first_name($row['name']) . ",\n\nThank you for contacting Football Connection. We received your " . mb_strtolower($label) . " and will reply to this email address.\n\nYour reference: FC-E" . str_pad((string)$id, 5, '0', STR_PAD_LEFT));
  log_event('enquiry.received', $label, $row['email'] ?: 'visitor');
  return $id;
}
/* Validates the common fields of a public form. Returns an error message or null. */
function enquiry_problem(array $f, bool $needMessage = true): ?string {
  if (($f['website'] ?? '') !== '') return 'Something went wrong. Please try again.';
  if (!rate_ok('enq:' . client_ip(), 12, 60)) return 'Too many messages from this connection. Please try again in an hour.';
  if (mb_strlen(trim((string)($f['name'] ?? ''))) < 2) return 'Please tell us your name.';
  if (!filter_var(trim((string)($f['email'] ?? '')), FILTER_VALIDATE_EMAIL)) return 'Please enter a valid email address so we can reply.';
  if ($needMessage && mb_strlen(trim((string)($f['message'] ?? ''))) < 5) return 'Please write a short message.';
  if (empty($f['consent'])) return 'Please agree that we may keep your details to reply to you.';
  return null;
}

/* ---------- Facebook updates: the Page timeline plus posts the team pins to a page ---------- */
const PIN_PLACES = ['home' => 'Home page', 'updates' => 'Updates page', 'events' => 'Events page', 'programmes' => 'Programmes page', 'branch' => 'A branch page', 'legend' => 'A legend’s page'];

/* Accepts a Facebook post, video, reel or photo address. Share links (facebook.com/share/…) only
   redirect, and Facebook will not embed them, so the editor is asked for the post's own address. */
function fb_post_problem(string $url): ?string {
  if (!preg_match('#^https://(www\.|web\.|m\.)?facebook\.com/[^\s"<>]+$|^https://fb\.watch/[\w-]+/?$#i', $url)) return 'Paste a Facebook link that starts with https://www.facebook.com/…';
  if (preg_match('#facebook\.com/share/#i', $url)) return 'That is a share link, which Facebook will not embed. Open it, then copy the address from the browser bar (it contains /posts/, /videos/, /reel/ or permalink).';
  return null;
}
function fb_kind(string $url): string { return preg_match('#/videos?/|/reel/|/watch|fb\.watch#i', $url) ? 'video' : 'post'; }
function fb_canonical(string $url): string { return (string)preg_replace('#^https://(web\.|m\.)?facebook\.com/#i', 'https://www.facebook.com/', $url); }
function pins_for(string $place, ?int $target = null): array {
  try {
    return $target === null
      ? all('SELECT * FROM pinned_posts WHERE placement = ? AND published = 1 ORDER BY sort, id DESC LIMIT 12', [$place])
      : all('SELECT * FROM pinned_posts WHERE placement = ? AND target_id = ? AND published = 1 ORDER BY sort, id DESC LIMIT 12', [$place, $target]);
  } catch (Throwable $e) { return []; }
}
