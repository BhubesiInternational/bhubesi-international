<?php
/* Video gallery. Videos live in the database (Management → Videos). The page lists only videos
   that can actually play: an MP4 that is on the server, or a YouTube or Facebook link.
   This is the fix for the broken gallery on the live site, where the MP4 files were never uploaded. */
declare(strict_types=1);

function gallery_index(array $p): void {
  $all = playable_videos();
  $events = array_values(array_unique(array_filter(array_column($all, 'event'))));
  $event = getq('event');
  $list = $event !== '' ? array_values(array_filter($all, fn($v) => $v['event'] === $event)) : $all;
  $current = null; $want = getq('v');
  foreach ($all as $v) if ($v['slug'] === $want) $current = $v;
  $current ??= $list[0] ?? null;
  render('gallery/index', compact('all', 'list', 'events', 'event', 'current'), [
    'title' => 'Video gallery', 'theme' => 'story',
    'desc' => 'Watch Football Connection videos: Legends Unite addresses, branch openings and community moments, in the words of the people who were there.',
  ]);
}
function video_meta(array $v): string { return implode(' · ', array_filter([$v['date'] ? fdate($v['date']) : '', $v['duration']])); }
function video_card_data(array $v): string {
  $d = ['slug' => $v['slug'], 'title' => $v['title'], 'speaker' => $v['speaker'], 'role' => $v['role'], 'event' => implode(' · ', array_filter([$v['event'], $v['place']])),
        'text' => $v['description'], 'meta' => video_meta($v), 'embed' => $v['source'] === 'file' ? '' : $v['embed'],
        'src' => $v['source'] === 'file' ? media_url($v['file']) : '', 'poster' => $v['poster_ok'] ? media_url($v['poster']) : ''];
  $s = ''; foreach ($d as $k => $x) $s .= ' data-' . $k . '="' . h($x) . '"';
  return $s;
}
