<?php
/* Video gallery manager (audit item 1). Each video is either an MP4 on this server or a YouTube or
   Facebook link. The list shows exactly why a video is not playing (file missing, link not
   recognised) and lets an editor attach files uploaded by FTP to /media/videos and /media/posters,
   because large MP4s are usually above the hosting upload limit. */
declare(strict_types=1);

const VIDEO_EVENTS = ['Legends Unite', 'Branch openings', 'Community', 'Events', 'Interviews'];

function video_state(array $v): array {
  if ($v['source'] === 'file') {
    if ($v['file'] === '') return ['missing', 'No MP4 chosen'];
    return media_exists($v['file']) ? ['ok', 'Playing'] : ['missing', 'File not on the server: ' . basename($v['file'])];
  }
  return video_embed($v) !== '' ? ['ok', 'Playing (' . ucfirst($v['source']) . ')'] : ['missing', 'Link not recognised'];
}
/* MP4s and images sitting in the media folders, e.g. uploaded by FTP. */
function media_files(string $dir, array $ext): array {
  $out = [];
  foreach (glob(MEDIA_DIR . '/' . $dir . '/*') ?: [] as $f) if (is_file($f) && in_array(strtolower(pathinfo($f, PATHINFO_EXTENSION)), $ext, true) && preg_match('/^[A-Za-z0-9._-]+$/', basename($f))) $out[] = 'media/' . $dir . '/' . basename($f);
  sort($out); return $out;
}

function admin_videos_index(array $p): void {
  $u = current_user();
  if (getq('new', 2) === '1') { admin_video_form(null); return; }
  if (is_post()) {
    $v = one('SELECT * FROM videos WHERE id = ?', [post_int('id')]);
    $act = post('act', 10);
    if ($v) {
      if ($act === 'toggle') { update('videos', (int)$v['id'], ['published' => $v['published'] ? 0 : 1, 'updated' => now()]); log_event($v['published'] ? 'video.hidden' : 'video.published', $v['title']); flash($v['published'] ? 'Video hidden from the site.' : 'Video is now public.'); }
      if ($act === 'feature') { q('UPDATE videos SET featured = 0'); update('videos', (int)$v['id'], ['featured' => 1]); log_event('video.featured', $v['title']); flash('This video now opens first in the gallery.'); }
      if ($act === 'up' || $act === 'down') {
        $list = array_column(all('SELECT id FROM videos ORDER BY sort, id'), 'id');
        $i = array_search($v['id'], $list); $j = $act === 'up' ? $i - 1 : $i + 1;
        if ($i !== false && isset($list[$j])) { [$list[$i], $list[$j]] = [$list[$j], $list[$i]]; foreach ($list as $k => $vid) q('UPDATE videos SET sort = ? WHERE id = ?', [$k + 1, $vid]); }
      }
    }
    redirect('/admin/videos');
  }
  $rows = all('SELECT * FROM videos ORDER BY sort, id');
  foreach ($rows as &$r) [$r['state'], $r['why']] = video_state($r); unset($r);
  $missing = count(array_filter($rows, fn($r) => $r['state'] === 'missing'));
  $files = media_files('videos', ['mp4']);
  $used = array_column($rows, 'file');
  $orphans = array_values(array_diff($files, $used));
  admin_render('videos', compact('rows', 'missing', 'orphans'), 'Videos');
}

function admin_videos_show(array $p): void {
  $v = one('SELECT * FROM videos WHERE id = ?', [(int)$p['id']]); if (!$v) abort(404);
  admin_video_form($v);
}

function admin_video_form(?array $v): void {
  $u = current_user(); $err = null;
  if (is_post()) {
    try {
      if (post('act', 10) === 'delete' && $v) {
        if (post('confirm', 3) !== 'yes') throw new RuntimeException('Tick the box to confirm the delete.');
        if (!empty($_POST['drop_files'])) { drop_file($v['file']); drop_file($v['poster']); }
        q('DELETE FROM videos WHERE id = ?', [$v['id']]); log_event('video.deleted', $v['title']); flash('Video deleted.'); redirect('/admin/videos');
      }
      $title = post('title', 140); if ($title === '') throw new RuntimeException('Give the video a title.');
      $row = ['title' => $title, 'speaker' => post('speaker', 160), 'role' => post('role', 200), 'place' => post('place', 140), 'duration' => post('duration', 10), 'description' => post('description', 900), 'note' => post('note', 600), 'updated' => now()];
      $row['event'] = post('event_new', 40) ?: post('event', 40);
      $d = post('date', 10); $row['date'] = valid_date($d) ? $d : '';
      $row['published'] = empty($_POST['published']) ? 0 : 1;
      $slug = $v['slug'] ?? unique_slug('videos', $title);
      if (post('source', 6) === 'link') {
        $url = clean_https(post('url', 500));
        $probe = ['url' => $url];
        if ($url === '' || video_embed($probe) === '') throw new RuntimeException('Paste a full YouTube or Facebook video link (https://…).');
        $row += ['source' => preg_match('#youtu#i', $url) ? 'youtube' : 'facebook', 'url' => $url, 'file' => ''];
      } else {
        $file = store_upload('video', 'video', $slug, false, 'videos');
        if (!$file) { $pick = post('existing', 200); $file = in_array($pick, media_files('videos', ['mp4']), true) ? $pick : ($v['file'] ?? ''); }
        if ($file === '') throw new RuntimeException('Upload an MP4, choose one already in /media/videos, or switch to a link.');
        $row += ['source' => 'file', 'file' => $file, 'url' => ''];
      }
      $poster = store_upload('poster', 'image', $slug, false, 'posters');
      if (!$poster) { $pick = post('existing_poster', 200); $poster = in_array($pick, media_files('posters', ['jpg', 'jpeg', 'png', 'webp']), true) ? $pick : ($v['poster'] ?? ''); }
      $row['poster'] = $poster;
      if ($v) update('videos', (int)$v['id'], $row);
      else { $row += ['slug' => $slug, 'sort' => (int)val('SELECT COALESCE(MAX(sort),0)+1 FROM videos'), 'created' => now()]; $v = ['id' => insert('videos', $row)]; }
      log_event(isset($v['slug']) ? 'video.edited' : 'video.added', $title);
      [$state] = video_state(one('SELECT * FROM videos WHERE id = ?', [$v['id']]));
      flash($state === 'ok' ? 'Video saved. It is playing in the gallery' . ($row['published'] ? '.' : ' once published.') : 'Saved, but it cannot play yet: check the file or link.', $state === 'ok' ? 'ok' : 'bad');
      redirect('/admin/videos/' . $v['id']);
    } catch (RuntimeException $e) { $err = $e->getMessage(); }
  }
  $v = $v ?: ['id' => 0, 'slug' => '', 'title' => '', 'speaker' => '', 'role' => '', 'event' => '', 'place' => '', 'date' => '', 'duration' => '', 'description' => '', 'source' => 'file', 'file' => '', 'url' => '', 'poster' => '', 'published' => 1, 'note' => ''];
  $state = $v['id'] ? video_state($v) : null;
  $files = media_files('videos', ['mp4']); $posters = media_files('posters', ['jpg', 'jpeg', 'png', 'webp']);
  $events = array_values(array_unique(array_merge(VIDEO_EVENTS, array_column(all("SELECT DISTINCT event FROM videos WHERE event <> ''"), 'event'))));
  admin_render('video', compact('v', 'state', 'files', 'posters', 'events', 'err'), $v['title'] ?: 'New video');
}
