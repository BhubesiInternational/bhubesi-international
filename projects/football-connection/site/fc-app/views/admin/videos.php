<div class="headrow"><div><h1>Videos</h1><p class="lede">The gallery shows only videos that can play. <?= $missing ? '<b>' . $missing . ' ' . ($missing === 1 ? 'video is' : 'videos are') . ' waiting for a file or link.</b>' : 'Every video is playing.' ?></p></div><a class="btn" href="/admin/videos?new=1">Add a video</a></div>
<?php if ($missing): ?><div class="card"><h2>Why videos go missing</h2><p>The website points to MP4 files in <b>public_html/media/videos</b>. If those files were never uploaded, the video cannot play. Upload the MP4s (H.264, “fast start”) by FTP or cPanel File Manager to that folder, with covers in <b>media/posters</b>, then open each video below and choose its file. Small files can be uploaded here directly. Or use a YouTube or Facebook link instead.</p></div><?php endif; ?>
<div class="card"><div class="vlist">
<?php foreach ($rows as $v): ?>
  <div class="vrow">
    <div class="vthumb"><?php if ($v['poster'] && media_exists($v['poster'])): ?><img src="<?= h(media_url($v['poster'])) ?>" alt="" loading="lazy"><?php endif; ?></div>
    <div class="vtext"><b><a href="/admin/videos/<?= (int)$v['id'] ?>"><?= h($v['title']) ?></a></b><br><small><?= h(implode(' · ', array_filter([$v['speaker'], $v['event'], $v['duration']]))) ?></small><br>
      <em class="b <?= $v['state'] === 'ok' ? 'ok' : 'red' ?>"><?= h($v['why']) ?></em> <?= $v['published'] ? '' : '<em class="b">Hidden</em>' ?><?= $v['featured'] ? ' <em class="b ok">Opens first</em>' : '' ?><?= !empty($v['note']) ? '<br><small class="red-t">' . h($v['note']) . '</small>' : '' ?></div>
    <div class="vact"><?= action_btn('up', '↑', ['id' => $v['id']]) ?><?= action_btn('down', '↓', ['id' => $v['id']]) ?><?= action_btn('toggle', $v['published'] ? 'Hide' : 'Publish', ['id' => $v['id']]) ?><?= $v['featured'] ? '' : action_btn('feature', 'Open first', ['id' => $v['id']]) ?></div>
  </div>
<?php endforeach; ?>
<?php if (!$rows): ?><p>No videos yet.</p><?php endif; ?>
</div></div>
<?php if ($orphans): ?><div class="card"><h2>Files on the server not used by any video</h2><ul class="plain"><?php foreach ($orphans as $o): ?><li><?= h(basename($o)) ?></li><?php endforeach; ?></ul><p class="fine">Open a video and choose one of these files, or add a new video.</p></div><?php endif; ?>
