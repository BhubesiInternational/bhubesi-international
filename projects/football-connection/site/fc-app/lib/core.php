<?php
/* Football Connection · core helpers: text, dates, JSON, database and migrations, activity log,
   mail and uploads. No output here: pages are rendered by views. */
declare(strict_types=1);

/* ---------- text and dates ---------- */
function h($s): string { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function now(): string { return date('c'); }
function today(): string { return date('Y-m-d'); }
function client_ip(): string { return substr((string)($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'), 0, 45); }
function norm_email(string $e): string { return strtolower(trim($e)); }
function token(int $bytes = 32): string { return bin2hex(random_bytes($bytes)); }
function post(string $k, int $max = 2000): string { $v = $_POST[$k] ?? ''; return is_string($v) ? mb_substr(trim($v), 0, $max) : ''; }
function getq(string $k, int $max = 200): string { $v = $_GET[$k] ?? ''; return is_string($v) ? mb_substr(trim($v), 0, $max) : ''; }
function post_int(string $k): int { return (int)($_POST[$k] ?? 0); }
function slugify(string $s): string { $t = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $s); $s = strtolower(trim((string)preg_replace('/[^A-Za-z0-9]+/', '-', $t ?: $s), '-')); return substr($s ?: 'item', 0, 60); }
function when(?string $iso, bool $time = true): string { if (!$iso) return '—'; $t = strtotime($iso); return $t ? date($time ? 'j M Y, H:i' : 'j F Y', $t) : '—'; }
function fdate(?string $ymd): string { return ($ymd && preg_match('/^\d{4}-\d{2}-\d{2}$/', $ymd)) ? date('j F Y', (int)strtotime($ymd)) : ''; }
function valid_date(string $d): bool { return (bool)preg_match('/^\d{4}-\d{2}-\d{2}$/', $d) && checkdate((int)substr($d, 5, 2), (int)substr($d, 8, 2), (int)substr($d, 0, 4)); }
function age_on(string $dob, ?string $on = null): int { return (int)date_diff(date_create($dob), date_create($on ?? today()))->y; }
function clean_https(string $u): string { $u = trim($u); return preg_match('#^https://[^\s"<>]+$#i', $u) ? $u : ''; }
function excerpt(string $s, int $n): string { return mb_strimwidth(trim($s), 0, $n, '…'); }
function initials(string $name): string { $w = array_slice(preg_split('/\s+/', trim($name)) ?: [], 0, 2); return mb_strtoupper(implode('', array_map(fn($x) => mb_substr($x, 0, 1), $w)) ?: 'FC'); }
function short_name(string $name): string { $p = preg_split('/\s+/', trim($name)) ?: ['']; return $p[0] . (count($p) > 1 ? ' ' . mb_substr(end($p), 0, 1) . '.' : ''); }
function first_name(string $name): string { return explode(' ', trim($name))[0] ?: 'supporter'; }
function wa_link(string $num, string $text = ''): string {
  $d = (string)preg_replace('/\D+/', '', $num); if ($d === '') return '';
  if (str_starts_with($d, '0')) $d = '27' . substr($d, 1);
  return 'https://wa.me/' . $d . ($text !== '' ? '?text=' . rawurlencode($text) : '');
}
function ini_bytes(string $v): int { $v = trim($v); $n = (int)$v; return match (strtolower(substr($v, -1))) { 'g' => $n << 30, 'm' => $n << 20, 'k' => $n << 10, default => $n }; }
function max_upload(): int { return min(ini_bytes((string)ini_get('upload_max_filesize')), ini_bytes((string)ini_get('post_max_size'))); }
function nice_bytes(int $b): string { return $b >= 1 << 20 ? round($b / (1 << 20)) . ' MB' : round($b / 1024) . ' KB'; }
/* Partner and public figures: small groups are never shown exactly (POPIA). */
function safe_count(int $n): string { return $n === 0 ? '0' : ($n < SMALL_COUNT ? 'Fewer than ' . SMALL_COUNT : number_format($n)); }

/* ---------- database ---------- */
function db(): PDO {
  static $pdo = null; if ($pdo) return $pdo;
  if (!in_array('sqlite', PDO::getAvailableDrivers(), true)) fatal('The server needs the PHP pdo_sqlite extension. In cPanel open Select PHP Version, then Extensions, and tick pdo_sqlite.');
  if (!is_dir(STORAGE_DIR) && !@mkdir(STORAGE_DIR, 0750, true)) fatal('The storage folder cannot be created. Check that fc-app/storage exists and is writable (755).');
  $new = !is_file(DB_FILE);
  $pdo = new PDO('sqlite:' . DB_FILE, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
  $pdo->exec('PRAGMA foreign_keys = ON; PRAGMA busy_timeout = 5000;');
  if ($new) @chmod(DB_FILE, 0640);
  migrate($pdo);
  return $pdo;
}
/* Numbered migrations in database/migrations. Version 1 is the v5.0 schema, so a database
   copied from v5.0 upgrades in place without losing anything. */
function migrate(PDO $pdo): void {
  $pdo->exec('CREATE TABLE IF NOT EXISTS meta (k TEXT PRIMARY KEY, v TEXT NOT NULL)');
  $ver = (int)($pdo->query("SELECT v FROM meta WHERE k = 'schema'")->fetchColumn() ?: 0);
  $files = glob(APP_DIR . '/database/migrations/*.{sql,php}', GLOB_BRACE) ?: [];
  sort($files);
  $seed = $ver === 0;
  foreach ($files as $f) {
    $n = (int)basename($f);
    if ($n <= $ver) continue;
    $pdo->beginTransaction();
    try {
      if (str_ends_with($f, '.sql')) $pdo->exec((string)file_get_contents($f));
      else { $run = require $f; $run($pdo); }
      $pdo->prepare("INSERT OR REPLACE INTO meta(k,v) VALUES('schema',?)")->execute([(string)$n]);
      $pdo->commit();
    } catch (Throwable $e) { $pdo->rollBack(); throw $e; }
  }
  if ($seed) { require_once APP_DIR . '/database/seed.php'; seed_platform($pdo); }
}
function q(string $sql, array $p = []): PDOStatement { $s = db()->prepare($sql); $s->execute($p); return $s; }
function one(string $sql, array $p = []): ?array { $r = q($sql, $p)->fetch(); return $r ?: null; }
function all(string $sql, array $p = []): array { return q($sql, $p)->fetchAll(); }
function val(string $sql, array $p = []) { return q($sql, $p)->fetchColumn(); }
function insert(string $table, array $row): int {
  $cols = array_keys($row);
  q('INSERT INTO ' . $table . ' (' . implode(',', $cols) . ') VALUES (' . implode(',', array_fill(0, count($cols), '?')) . ')', array_values($row));
  return (int)db()->lastInsertId();
}
function update(string $table, int $id, array $row): void {
  if (!$row) return;
  $set = implode(',', array_map(fn($c) => "$c = ?", array_keys($row)));
  q("UPDATE $table SET $set WHERE id = ?", [...array_values($row), $id]);
}
function unique_slug(string $table, string $base): string {
  $base = slugify($base); $s = $base; $n = 2;
  while (val("SELECT 1 FROM $table WHERE slug = ?", [$s])) $s = $base . '-' . $n++;
  return $s;
}
function in_list(array $ids): string { return implode(',', array_map('intval', $ids ?: [0])); }

/* ---------- settings (site notice etc.) ---------- */
function setting(string $k, $default = null) { $v = val('SELECT v FROM meta WHERE k = ?', ['set.' . $k]); if ($v === false || $v === null) return $default; $d = json_decode((string)$v, true); return $d ?? $default; }
function set_setting(string $k, $v): void { q('INSERT OR REPLACE INTO meta(k,v) VALUES(?,?)', ['set.' . $k, json_encode($v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]); }

/* ---------- activity log ---------- */
function log_event(string $action, string $detail = '', ?string $who = null): void {
  try { insert('activity', ['t' => now(), 'who' => $who ?? (current_user()['email'] ?? 'visitor'), 'ip' => client_ip(), 'action' => $action, 'detail' => mb_substr($detail, 0, 300)]); } catch (Throwable $e) {}
}

/* ---------- mail ---------- */
function send_mail(string $to, string $subject, string $body, string $replyTo = ''): bool {
  $headers = "From: " . SITE_NAME . " <" . MAIL_FROM . ">\r\nReply-To: " . ($replyTo ?: OWNER_EMAIL) . "\r\nContent-Type: text/plain; charset=UTF-8\r\nX-Mailer: FC-Platform";
  $body .= "\n\n--\nFootball Connection · More than just a fan.\n" . SITE_URL;
  $subj = '=?UTF-8?B?' . base64_encode($subject) . '?=';
  if ($test = getenv('FC_MAIL_LOG')) { @file_put_contents($test, json_encode(['to' => $to, 'subject' => $subject, 'body' => $body]) . "\n", FILE_APPEND); return true; }
  $ok = @mail($to, $subj, $body, $headers, '-f' . MAIL_FROM);
  if (!$ok) $ok = @mail($to, $subj, $body, $headers);
  if (!$ok) @file_put_contents(STORAGE_DIR . '/logs/mail-failures.log', date('c') . ' ' . $subject . "\n", FILE_APPEND);
  return (bool)$ok;
}
function url(string $path = ''): string { return SITE_URL . '/' . ltrim($path, '/'); }
function staff_emails(string ...$roles): array {
  $roles = $roles ?: ['owner', 'editor', 'moderator'];
  if (!in_array('owner', $roles, true)) $roles[] = 'owner';
  $list = array_column(all("SELECT email FROM users WHERE status = 'active' AND staff_role IN (" . implode(',', array_fill(0, count($roles), '?')) . ")", $roles), 'email');
  return $list ?: [OWNER_EMAIL];   // before the team is set up, every alert still reaches the owner's inbox
}
function notify_staff(string $subject, string $body, string ...$roles): void { foreach (staff_emails(...$roles) as $e) send_mail($e, $subject, $body); }

/* ---------- uploads ---------- */
const UPLOAD_TYPES = [
  'image' => ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'],
  'video' => ['video/mp4' => 'mp4', 'video/quicktime' => 'mp4', 'application/octet-stream' => 'mp4'],
  'doc'   => ['application/pdf' => 'pdf', 'image/jpeg' => 'jpg', 'image/png' => 'png'],
  'asset' => ['application/pdf' => 'pdf', 'image/jpeg' => 'jpg', 'image/png' => 'png', 'video/mp4' => 'mp4', 'audio/mpeg' => 'mp3', 'application/zip' => 'zip'],
];
/* Stores an upload. Public files go to public_html/media/<dir>; private ones to fc-app/storage/private/<dir>.
   Returns the stored path ("media/avatars/x.jpg" or "private/docs/x.pdf"). */
function store_upload(string $field, string $kind, string $prefix, bool $private = false, ?string $dir = null): ?string {
  if (empty($_FILES[$field]) || ($_FILES[$field]['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return null;
  $f = $_FILES[$field];
  if (in_array($f['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) throw new RuntimeException('The file is larger than this server accepts (' . nice_bytes(max_upload()) . ').');
  if ($f['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($f['tmp_name'])) throw new RuntimeException('The upload did not finish. Try again.');
  $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
  $types = UPLOAD_TYPES[$kind];
  if (!isset($types[$mime])) throw new RuntimeException(['image' => 'Upload a JPG, PNG or WebP image.', 'video' => 'Upload an MP4 video file.', 'doc' => 'Upload a PDF, JPG or PNG.', 'asset' => 'Upload a PDF, image, MP4, MP3 or ZIP file.'][$kind]);
  if ($kind === 'video' && file_get_contents($f['tmp_name'], false, null, 4, 4) !== 'ftyp') throw new RuntimeException('That file is not a playable MP4. Export it as MP4 (H.264) and try again.');
  if (str_starts_with($mime, 'image/') && !@getimagesize($f['tmp_name'])) throw new RuntimeException('That image could not be read.');
  if ($mime === 'application/pdf' && file_get_contents($f['tmp_name'], false, null, 0, 5) !== '%PDF-') throw new RuntimeException('That PDF could not be read.');
  $dir = $dir ?? ($private ? 'docs' : ['image' => 'avatars', 'video' => 'videos'][$kind] ?? 'avatars');
  $name = slugify($prefix) . '-' . substr(token(4), 0, 8) . '.' . $types[$mime];
  $base = $private ? PRIVATE_DIR . '/' . $dir : MEDIA_DIR . '/' . $dir;
  if (!is_dir($base)) @mkdir($base, $private ? 0750 : 0755, true);
  if (!move_uploaded_file($f['tmp_name'], $base . '/' . $name)) throw new RuntimeException('Could not store the file. Check that the folder is writable.');
  @chmod($base . '/' . $name, $private ? 0640 : 0644);
  return ($private ? 'private/' : 'media/') . $dir . '/' . $name;
}
function file_path(?string $rel): ?string {
  if (!$rel) return null;
  if (preg_match('#^media/(videos|posters|avatars|memorial)/[A-Za-z0-9._-]+$#', $rel)) return PUBLIC_DIR . '/' . $rel;
  if (preg_match('#^private/(docs|rights|memorial)/[A-Za-z0-9._-]+$#', $rel)) return STORAGE_DIR . '/' . $rel;
  if (preg_match('#^private/[A-Za-z0-9._-]+$#', $rel)) return STORAGE_DIR . '/' . $rel;   // v5.0 layout
  return null;
}
function drop_file(?string $rel): void { $p = file_path($rel); if ($p && is_file($p)) @unlink($p); }
/* Moves a private memorial photo into the public folder once the committee approves the tribute. */
function publish_private_photo(string $rel, string $dir = 'memorial'): string {
  if (!str_starts_with($rel, 'private/')) return $rel;
  $src = file_path($rel); if (!$src || !is_file($src)) return '';
  if (!is_dir(MEDIA_DIR . '/' . $dir)) @mkdir(MEDIA_DIR . '/' . $dir, 0755, true);
  $dest = 'media/' . $dir . '/' . basename($src);
  if (!@rename($src, PUBLIC_DIR . '/' . $dest)) { if (!@copy($src, PUBLIC_DIR . '/' . $dest)) return $rel; @unlink($src); }
  @chmod(PUBLIC_DIR . '/' . $dest, 0644);
  return $dest;
}
/* The reverse: when a family asks for a tribute to be hidden, its photo leaves the public folder too. */
function unpublish_photo(string $rel, string $dir = 'memorial'): string {
  if (!str_starts_with($rel, 'media/')) return $rel;
  $src = file_path($rel); if (!$src || !is_file($src)) return $rel;
  if (!is_dir(PRIVATE_DIR . '/' . $dir)) @mkdir(PRIVATE_DIR . '/' . $dir, 0750, true);
  $dest = 'private/' . $dir . '/' . basename($src);
  return @rename($src, STORAGE_DIR . '/' . $dest) ? $dest : $rel;
}
function media_exists(?string $rel): bool { $p = file_path($rel); return $p !== null && is_file($p) && filesize($p) > 0; }

/* ---------- shared labels ---------- */
const ROLE_LABELS = ['supporter' => 'Supporter', 'member' => 'Branch member', 'branch_exec' => 'Branch executive', 'business' => 'Business', 'partner' => 'Partner', 'legend' => 'Legend (or representative)'];
const STAFF_LABELS = ['owner' => 'Owner', 'moderator' => 'Moderator', 'editor' => 'Editor'];
const PROFILE_TYPES = ['member' => 'Supporter', 'legend' => 'Legend', 'business' => 'Business', 'partner' => 'Partner'];
const OPP_CATS = ['trial' => 'Trial', 'job' => 'Job', 'sponsorship' => 'Sponsorship', 'partnership' => 'Partnership', 'event' => 'Event', 'volunteer' => 'Volunteer'];
const LISTING_CATS = ['Food and catering', 'Transport and travel', 'Printing and branding', 'Clothing and merchandise', 'Events and entertainment', 'Media and photography', 'Building and maintenance', 'Beauty and wellness', 'Professional services', 'Other'];
const ASSET_TYPES = ['match_footage' => 'Match footage', 'image' => 'Image', 'logo' => 'Logo or mark', 'music' => 'Music', 'document' => 'Document', 'other' => 'Other'];
const MEMORIAL_KINDS = ['supporter' => 'Supporter', 'legend' => 'Legend', 'executive' => 'Branch or club executive', 'collective' => 'Remembered together', 'other' => 'Friend of the game'];
const REGIONS = ['Soweto', 'Johannesburg', 'East Rand', 'West Rand', 'Vaal', 'Pretoria and Tshwane', 'Rest of Gauteng', 'KwaZulu-Natal', 'Eastern Cape', 'Western Cape', 'Free State', 'Limpopo', 'Mpumalanga', 'North West', 'Northern Cape', 'Outside South Africa'];
const TIERS = [[0, 'Rising'], [100, 'Established'], [500, 'Standout'], [1500, 'Elite'], [5000, 'Icon']];
function tier_for(int $points): string { $t = 'Rising'; foreach (TIERS as [$min, $name]) if ($points >= $min) $t = $name; return $t; }

/* Enquiry forms (the pop-up "request" forms and the Contact and Partner pages). Each kind is
   saved to the database and routed to the right desk. */
const ENQUIRY_KINDS = [
  'contact'            => ['General enquiry', 'owner'],
  'partner-submit'     => ['Partnership enquiry', 'owner'],
  'join-supporter'     => ['Connect with a supporters group', 'moderator'],
  'branch-register'    => ['Branch registration (website form)', 'moderator'],
  'branch-update'      => ['Branch details update', 'moderator'],
  'heritage-submit'    => ['Heritage contribution', 'editor'],
  'support-request'    => ['Community support enquiry', 'moderator'],
  'stokvel'            => ['Stokvel network interest', 'owner'],
  'business-submit'    => ['Business listing (website form)', 'moderator'],
  'opportunity-submit' => ['Opportunity to share', 'moderator'],
  'event-submit'       => ['Branch event proposal', 'moderator'],
  'legend-correction'  => ['Legends register correction', 'editor'],
  'legend-enquiry'     => ['Legend appearance or enquiry', 'owner'],
  'early-access'       => ['Early access request', 'moderator'],
  'memorial-family'    => ['Family request about a tribute', 'moderator'],
];
