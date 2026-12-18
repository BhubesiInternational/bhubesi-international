<?php
/* First-run content, for a brand-new database only (an upgraded v5.0 database keeps its own). */
function seed_platform(PDO $pdo): void {
  $t = date('c');
  $ins = fn(string $sql, array $p) => $pdo->prepare($sql)->execute($p);

  // Branch directory. Branches marked pending wait for verification with their executives.
  $branches = [
    ['Greater Motlana Branch', 'Orlando Pirates', 'Soweto', 'Soweto, Gauteng', 'Supporters from the branch were welcomed at Legends Unite in Diepkloof on 10 December 2026.', 'active'],
    ['Gauteng Provincial Supporters Structure (GPSS)', 'Orlando Pirates', 'Rest of Gauteng', 'Gauteng', 'The Orlando Pirates supporters structure for Gauteng, and our partner for the 2026 programme and Legends Unite, working with branches across the province.', 'active'],
    ['Tshepisong Branch', 'Orlando Pirates', 'West Rand', 'Tshepisong, Gauteng', 'Opened on 7 November 2026. Details to be verified with the branch executive.', 'pending'],
    ['Greater Mogale City Branch', 'Orlando Pirates', 'West Rand', 'Mogale City, Gauteng', 'Details to be verified with the branch executive.', 'pending'],
    ['Greater Pimville Branch', 'Orlando Pirates', 'Soweto', 'Pimville, Soweto', 'Details to be verified with the branch executive.', 'pending'],
  ];
  foreach ($branches as [$n, $club, $region, $city, $about, $st]) $ins('INSERT INTO branches(name,slug,club,region,city,about,status,created) VALUES(?,?,?,?,?,?,?,?)', [$n, slugify($n), $club, $region, $city, $about, $st, $t]);

  // Memorial: the Ellis Park tragedy, remembered every 11 April (Q22)
  $ins('INSERT INTO memorials(slug,name,kind,club,passed,passed_text,tribute,status,family_ok,decided_by,decided_at,created) VALUES(?,?,?,?,?,?,?,?,?,?,?,?)', [
    'ellis-park-2001', 'The 43 supporters of Ellis Park', 'collective', 'Orlando Pirates and Kaizer Chiefs', '2001-04-11', 'Ellis Park Stadium, Johannesburg · 11 April 2001',
    "On 11 April 2001, 43 supporters went to Ellis Park to watch the Soweto Derby and never came home. They were sons and daughters, parents and friends, and they wore both colours. Every 11 April we stop for a minute to remember them, together, as one football family.",
    'approved', 1, 'system', $t, $t]);

  foreach ([['Verified', 'gold', 'Identity and role confirmed by Football Connection.'], ['Founding member', 'platinum', 'Joined in the first year of the platform.'], ['Branch builder', 'silver', 'Helped register or grow a branch.'], ['Community champion', 'gold', 'Recognised for service to supporters.'], ['Legend', 'platinum', 'A verified career in the game.']] as [$n, $tier, $d])
    $ins('INSERT INTO badges(name,tier,description) VALUES(?,?,?)', [$n, $tier, $d]);

  // Legends research register: imported as HIDDEN drafts (Q12, Q13). Published one by one from the
  // legends desk, only after the legend or their family approves the text.
  $rows = json_decode((string)@file_get_contents(__DIR__ . '/legends-research.json'), true) ?: [];
  $used = [];
  foreach ($rows as $r) {
    $name = trim((string)($r['n'] ?? '')); if ($name === '') continue;
    $slug = slugify($name); $base = $slug; $i = 2; while (isset($used[$slug])) $slug = $base . '-' . $i++; $used[$slug] = 1;
    $ins('INSERT INTO profiles(type,slug,display_name,nickname,position,years_active,bio,club,status,managed_by_fc,research_note,created) VALUES(?,?,?,?,?,?,?,?,?,?,?,?)', [
      'legend', $slug, $name, (string)($r['k'] ?? ''), (string)($r['p'] ?? ''), (string)($r['y'] ?? ''), (string)($r['t'] ?? ''), 'Orlando Pirates',
      'draft', 1, trim('Status: ' . ($r['s'] ?? '') . "\nSources: " . ($r['src'] ?? '') . "\nTo verify: " . ($r['v'] ?? '')), $t]);
  }
}
