<?php
/* Updates (editors): pin Facebook posts, videos and reels to the pages where they matter.
   The Page timeline itself is live on the home and Updates pages and needs no work here. */
declare(strict_types=1);

function admin_updates_index(array $p): void {
  $u = current_user(); $err = null; $f = [];
  if (is_post()) {
    $act = post('act', 10);
    try {
      if ($act === 'add') {
        $f = $_POST;
        $url = fb_canonical(trim(post('url', 600)));
        if ($e = fb_post_problem($url)) throw new RuntimeException($e);
        $place = post('placement', 12); if (!isset(PIN_PLACES[$place])) $place = 'updates';
        $target = null;
        if ($place === 'branch') { $target = post_int('branch_id'); if (!val("SELECT 1 FROM branches WHERE id = ?", [$target])) throw new RuntimeException('Choose the branch.'); }
        if ($place === 'legend') { $target = post_int('legend_id'); if (!val("SELECT 1 FROM profiles WHERE id = ? AND type = 'legend'", [$target])) throw new RuntimeException('Choose the legend.'); }
        insert('pinned_posts', ['url' => $url, 'kind' => fb_kind($url), 'title' => post('title', 140), 'placement' => $place, 'target_id' => $target, 'sort' => 0, 'published' => 1, 'created_by' => $u['email'], 'created' => now()]);
        log_event('update.pinned', PIN_PLACES[$place] . ' · ' . $url); flash('Pinned. It now shows on the ' . mb_strtolower(PIN_PLACES[$place]) . '.'); redirect('/admin/updates');
      }
      $pin = one('SELECT * FROM pinned_posts WHERE id = ?', [post_int('id')]);
      if (!$pin) throw new RuntimeException('That pin no longer exists.');
      if ($act === 'toggle') { update('pinned_posts', (int)$pin['id'], ['published' => $pin['published'] ? 0 : 1, 'updated' => now()]); flash($pin['published'] ? 'Hidden.' : 'Showing again.'); }
      if ($act === 'top') { q('UPDATE pinned_posts SET sort = sort + 1 WHERE placement = ?', [$pin['placement']]); update('pinned_posts', (int)$pin['id'], ['sort' => 0]); flash('Moved to the top.'); }
      if ($act === 'delete') { q('DELETE FROM pinned_posts WHERE id = ?', [$pin['id']]); log_event('update.unpinned', $pin['url']); flash('Removed. The post stays on Facebook.'); }
      redirect('/admin/updates');
    } catch (RuntimeException $e) { $err = $e->getMessage(); }
  }
  $rows = all("SELECT x.*, b.name AS bname, l.display_name AS lname FROM pinned_posts x LEFT JOIN branches b ON x.placement = 'branch' AND b.id = x.target_id LEFT JOIN profiles l ON x.placement = 'legend' AND l.id = x.target_id ORDER BY x.placement, x.sort, x.id DESC");
  $branches = all("SELECT id, name FROM branches WHERE status = 'active' ORDER BY name");
  $legends = all("SELECT id, display_name FROM profiles WHERE type = 'legend' AND status = 'published' ORDER BY display_name");
  admin_render('updates', compact('rows', 'branches', 'legends', 'err', 'f'), 'Updates');
}
