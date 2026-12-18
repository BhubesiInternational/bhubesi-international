<?php
/* Badges and ratings: award recognition; tiers follow profile views. */
declare(strict_types=1);

function admin_badges_index(array $p): void {
  $u = current_user(); $err = null;
  if (is_post()) {
    try {
      $act = post('act', 10);
      if ($act === 'new') { $n = post('name', 60); if ($n === '') throw new RuntimeException('Name the badge.'); $t = post('tier', 10); insert('badges', ['name' => $n, 'tier' => in_array($t, ['bronze', 'silver', 'gold', 'platinum'], true) ? $t : 'bronze', 'description' => post('description', 200)]); log_event('badge.created', $n); flash('Badge created.'); }
      if ($act === 'award') {
        $pr = one("SELECT id, display_name FROM profiles WHERE (slug = ? OR display_name = ?) AND status = 'published'", [post('profile', 120), post('profile', 120)]);
        if (!$pr) throw new RuntimeException('Published profile not found. Use the exact public name or its address name.');
        q('INSERT OR IGNORE INTO profile_badges(profile_id, badge_id, awarded_by, created) VALUES(?,?,?,?)', [$pr['id'], post_int('badge'), $u['email'], now()]);
        log_event('badge.awarded', $pr['display_name']); flash('Badge awarded to ' . $pr['display_name'] . '.');
      }
      if ($act === 'revoke') { q('DELETE FROM profile_badges WHERE id = ?', [post_int('pbid')]); log_event('badge.revoked'); flash('Badge removed.'); }
      if ($act === 'verify') { $pid = post_int('pid'); q("UPDATE profiles SET verified = 1 - verified WHERE id = ? AND type <> 'legend'", [$pid]); log_event('profile.verify_toggled', '#' . $pid); flash('Updated.'); }
      redirect('/admin/badges');
    } catch (RuntimeException $e) { $err = $e->getMessage(); }
  }
  $badges = all('SELECT b.*, (SELECT COUNT(*) FROM profile_badges x WHERE x.badge_id = b.id) AS n FROM badges b ORDER BY b.id');
  $awarded = all('SELECT x.id, x.created, x.awarded_by, b.name AS badge, p.display_name FROM profile_badges x JOIN badges b ON b.id = x.badge_id JOIN profiles p ON p.id = x.profile_id ORDER BY x.created DESC LIMIT 100');
  $top = all("SELECT id, display_name, type, views, verified FROM profiles WHERE status = 'published' ORDER BY views DESC LIMIT 25");
  admin_render('badges', compact('badges', 'awarded', 'top', 'err'), 'Badges');
}
