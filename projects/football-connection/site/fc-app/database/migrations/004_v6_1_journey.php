<?php
/* v6.1: the sign-up journey map.
   users.intent keeps the path someone chose when they joined (supporter, member, business ...),
   so their map starts on the right road even before they request the role.
   users.seen records milestones we cannot read from other tables (opened their card, read updates). */
return function (PDO $pdo): void {
  $cols = array_column($pdo->query('PRAGMA table_info(users)')->fetchAll(PDO::FETCH_ASSOC), 'name');
  if (!in_array('intent', $cols, true)) $pdo->exec("ALTER TABLE users ADD COLUMN intent TEXT NOT NULL DEFAULT 'supporter'");
  if (!in_array('seen', $cols, true)) $pdo->exec("ALTER TABLE users ADD COLUMN seen TEXT NOT NULL DEFAULT ''");
};
