<?php
/* v6.0: enquiries inbox, video library in the database, site settings, and privacy fixes. */
return function (PDO $pdo): void {
  $pdo->exec(<<<SQL
CREATE TABLE IF NOT EXISTS enquiries (
  id INTEGER PRIMARY KEY,
  kind TEXT NOT NULL,                      -- see ENQUIRY_KINDS
  name TEXT NOT NULL DEFAULT '',
  email TEXT NOT NULL DEFAULT '',
  phone TEXT NOT NULL DEFAULT '',
  organisation TEXT NOT NULL DEFAULT '',
  topic TEXT NOT NULL DEFAULT '',
  message TEXT NOT NULL DEFAULT '',
  fields TEXT NOT NULL DEFAULT '{}',       -- the form's other answers, as JSON
  page TEXT NOT NULL DEFAULT '',
  user_id INTEGER REFERENCES users(id) ON DELETE SET NULL,
  status TEXT NOT NULL DEFAULT 'new',      -- new, open, closed
  notes TEXT NOT NULL DEFAULT '',
  handled_by TEXT NOT NULL DEFAULT '',
  consent_at TEXT NOT NULL DEFAULT '',
  ip TEXT NOT NULL DEFAULT '',
  created TEXT NOT NULL,
  updated TEXT NOT NULL DEFAULT ''
);
CREATE INDEX IF NOT EXISTS ix_enq ON enquiries(status, created);

CREATE TABLE IF NOT EXISTS videos (
  id INTEGER PRIMARY KEY,
  slug TEXT NOT NULL UNIQUE,
  title TEXT NOT NULL,
  speaker TEXT NOT NULL DEFAULT '',
  role TEXT NOT NULL DEFAULT '',
  event TEXT NOT NULL DEFAULT '',
  place TEXT NOT NULL DEFAULT '',
  date TEXT NOT NULL DEFAULT '',
  duration TEXT NOT NULL DEFAULT '',
  description TEXT NOT NULL DEFAULT '',
  source TEXT NOT NULL DEFAULT 'file',     -- file, youtube, facebook
  file TEXT NOT NULL DEFAULT '',           -- media/videos/x.mp4
  url TEXT NOT NULL DEFAULT '',            -- YouTube or Facebook link
  poster TEXT NOT NULL DEFAULT '',         -- media/posters/x.jpg
  featured INTEGER NOT NULL DEFAULT 0,
  published INTEGER NOT NULL DEFAULT 1,
  sort INTEGER NOT NULL DEFAULT 0,
  created TEXT NOT NULL,
  updated TEXT NOT NULL DEFAULT ''
);
CREATE INDEX IF NOT EXISTS ix_videos ON videos(published, sort);
SQL);

  $now = date('c');
  // New columns (added only if missing, so a v5 database upgrades in place).
  $cols = fn(string $t) => array_column($pdo->query("PRAGMA table_info($t)")->fetchAll(PDO::FETCH_ASSOC), 'name');
  if (!in_array('photo', $cols('listings'), true)) $pdo->exec("ALTER TABLE listings ADD COLUMN photo TEXT NOT NULL DEFAULT ''");
  if (!in_array('updated', $cols('memorials'), true)) $pdo->exec("ALTER TABLE memorials ADD COLUMN updated TEXT NOT NULL DEFAULT ''");
  if (!in_array('quote_contact', $cols('quotes'), true)) $pdo->exec("ALTER TABLE quotes ADD COLUMN quote_contact TEXT NOT NULL DEFAULT ''");

  // Gallery: import the v4.3/v5.0 list (content/videos.json) if it is on the server, else the known list.
  $json = is_file(PUBLIC_DIR . '/content/videos.json') ? PUBLIC_DIR . '/content/videos.json' : APP_DIR . '/database/videos-v5.json';
  $doc = json_decode((string)@file_get_contents($json), true);
  $ins = $pdo->prepare('INSERT OR IGNORE INTO videos(slug,title,speaker,role,event,place,date,duration,description,source,file,url,poster,featured,published,sort,created) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
  foreach (($doc['videos'] ?? []) as $i => $v) {
    $url = (string)($v['url'] ?? '');
    $src = ($v['source'] ?? 'file') === 'file' ? 'file' : (preg_match('/facebook|fb\.watch/i', $url) ? 'facebook' : 'youtube');
    $ins->execute([slugify((string)($v['id'] ?? $v['title'] ?? 'video-' . $i)), (string)($v['title'] ?? 'Video'), (string)($v['speaker'] ?? ''), (string)($v['role'] ?? ''), (string)($v['event'] ?? ''), (string)($v['place'] ?? ''), (string)($v['date'] ?? ''), (string)($v['duration'] ?? ''), (string)($v['description'] ?? ''), $src, (string)($v['file'] ?? ''), $url, (string)($v['poster'] ?? ''), !empty($v['featured']) ? 1 : 0, ($v['published'] ?? true) ? 1 : 0, (int)($v['order'] ?? $i + 1), $now]);
  }
  // Site notice: from content/notice.json into settings
  $n = json_decode((string)@file_get_contents(PUBLIC_DIR . '/content/notice.json'), true);
  if (is_array($n)) $pdo->prepare("INSERT OR REPLACE INTO meta(k,v) VALUES('set.notice',?)")->execute([json_encode($n, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]);

  // Privacy fix: photos of tributes that are not yet approved must not sit in the public media folder.
  foreach ($pdo->query("SELECT id, photo FROM memorials WHERE status <> 'approved' AND photo LIKE 'media/memorial/%'")->fetchAll() as $m) {
    $src = PUBLIC_DIR . '/' . $m['photo'];
    if (!is_file($src)) continue;
    @mkdir(PRIVATE_DIR . '/memorial', 0750, true);
    $dest = 'private/memorial/' . basename($src);
    if (@rename($src, STORAGE_DIR . '/' . $dest)) $pdo->prepare('UPDATE memorials SET photo = ? WHERE id = ?')->execute([$dest, $m['id']]);
  }
};
