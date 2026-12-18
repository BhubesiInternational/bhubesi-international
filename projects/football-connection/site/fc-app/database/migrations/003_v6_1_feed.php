<?php
/* v6.1: Facebook updates (pinned posts), internal notes on videos, and the December 2026 clips. */
return function (PDO $pdo): void {
  $pdo->exec(<<<SQL
CREATE TABLE IF NOT EXISTS pinned_posts (
  id INTEGER PRIMARY KEY,
  url TEXT NOT NULL,                       -- a Facebook post, video or reel link
  kind TEXT NOT NULL DEFAULT 'post',       -- post or video (decides the embed)
  title TEXT NOT NULL DEFAULT '',          -- shown above the embed and in the fallback link
  placement TEXT NOT NULL DEFAULT 'updates', -- home, updates, events, programmes, branch, legend
  target_id INTEGER,                       -- branch or legend profile id, when placement needs one
  sort INTEGER NOT NULL DEFAULT 0,
  published INTEGER NOT NULL DEFAULT 1,
  created_by TEXT NOT NULL DEFAULT '',
  created TEXT NOT NULL,
  updated TEXT NOT NULL DEFAULT ''
);
CREATE INDEX IF NOT EXISTS ix_pins ON pinned_posts(placement, published, sort);
SQL);
  $cols = array_column($pdo->query('PRAGMA table_info(videos)')->fetchAll(PDO::FETCH_ASSOC), 'name');
  if (!in_array('note', $cols, true)) $pdo->exec("ALTER TABLE videos ADD COLUMN note TEXT NOT NULL DEFAULT ''");

  $now = date('c');
  $max = (int)$pdo->query('SELECT COALESCE(MAX(sort),0) FROM videos')->fetchColumn();
  $add = $pdo->prepare('INSERT OR IGNORE INTO videos(slug,title,speaker,role,event,place,date,duration,description,source,file,poster,featured,published,sort,note,created) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,0,?,?,?,?)');
  $add->execute(['legends-unite-invitation', 'Legends Unite: the invitation', 'Football Connection', '', 'Legends Unite', 'Diepkloof Hostel Hall, Soweto', '2026-12-10', '0:10',
    'Human Rights Day, closing the 16 Days of Activism. Thursday 10 December 2026, 09:00 to 15:00, Diepkloof Hostel Hall. Everyone welcome.',
    'file', 'media/videos/legends-unite-invitation.mp4', 'media/posters/legends-unite-invitation.jpg', 1, $max + 1, '', $now]);
  $add->execute(['not-in-our-homes-gbvf', 'Not in our homes: supporters stand against GBVF', 'Orlando Pirates supporters', '', 'Community', '', '2026-12-10', '0:30',
    'Not in our homes. Not in our branches. Not at our arena. Not in our team. Need help? 24 hours, free: GBV Command Centre 0800 428 428.',
    'file', 'media/videos/not-in-our-homes-gbvf.mp4', 'media/posters/not-in-our-homes-gbvf.jpg', 0, $max + 2,
    'Held back: the clip still shows the old "The African Football Connection" logo and end card ("Presented by The African Football Connection with GPSS"). Publish once a re-export with the FC logo is uploaded.', $now]);
};
