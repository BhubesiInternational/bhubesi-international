<section class="page-hero"><div class="wrap">
  <p class="crumbs"><a href="/">Home</a> / Video gallery</p>
  <h1>In their own <span>words</span></h1>
  <p class="lede">Leaders, legends and supporters, on camera. Watch the addresses from Legends Unite, our branch openings and the community moments that remind us why we do this.</p>
</div></section>
<section class="vg"><div class="wrap">
<?php if (!$current): ?>
  <div class="vg-stage vg-none"><div class="vg-info"><h2>Videos are on their way</h2><p>We are preparing the Legends Unite addresses and branch moments for the gallery. In the meantime, follow us on <a href="https://www.facebook.com/profile.php?id=61596085895098" target="_blank" rel="noopener">Facebook</a> for the latest.</p></div></div>
<?php else: $c = $current; ?>
  <div class="vg-stage" id="vgStage" data-slug="<?= h($c['slug']) ?>">
    <div class="vg-player">
    <?php if ($c['source'] === 'file'): ?>
      <video controls playsinline preload="metadata"<?= $c['poster_ok'] ? ' poster="' . h(media_url($c['poster'])) . '"' : '' ?>><source src="<?= h(media_url($c['file'])) ?>" type="video/mp4">Your browser cannot play this video. <a href="<?= h(media_url($c['file'])) ?>">Download it</a>.</video>
    <?php else: ?>
      <iframe src="<?= h($c['embed']) ?>" title="<?= h($c['title']) ?>" allow="encrypted-media; fullscreen; picture-in-picture" allowfullscreen loading="lazy"></iframe>
    <?php endif; ?>
    </div>
    <div class="vg-info">
      <p class="eyebrow" id="vgEvent"><?= h(implode(' · ', array_filter([$c['event'], $c['place']]))) ?></p>
      <h2 id="vgTitle"><?= h($c['title']) ?></h2>
      <p class="vg-who"><b id="vgSpeaker"><?= h($c['speaker']) ?></b><span id="vgRole"><?= h($c['role']) ?></span></p>
      <p id="vgDesc"><?= h($c['description']) ?></p>
      <p class="vg-meta" id="vgMeta"><?= h(video_meta($c)) ?></p>
      <div class="bact"><button type="button" class="btn ghost" id="vgShare">Copy link to this video</button><span class="vg-copied" id="vgCopied" hidden>Link copied</span></div>
    </div>
  </div>
  <div class="vg-bar">
    <?php if (count($events) > 1): ?><nav class="rfilters" aria-label="Filter videos"><a class="vg-chip" href="/gallery"<?= $event === '' ? ' aria-pressed="true"' : '' ?>>All</a><?php foreach ($events as $e): ?><a class="vg-chip" href="/gallery?event=<?= h(urlencode($e)) ?>"<?= $event === $e ? ' aria-pressed="true"' : '' ?>><?= h($e) ?></a><?php endforeach; ?></nav><?php else: ?><span></span><?php endif; ?>
    <p class="vg-count"><?= count($list) ?> <?= count($list) === 1 ? 'video' : 'videos' ?></p>
  </div>
  <div class="vg-grid" id="vgGrid">
  <?php foreach ($list as $v): ?>
    <a class="vg-card" href="/gallery?v=<?= h(urlencode($v['slug'])) ?>" aria-current="<?= $v['slug'] === $c['slug'] ? 'true' : 'false' ?>"<?= video_card_data($v) ?>>
      <span class="vg-thumb"><?php if ($v['poster_ok']): ?><img src="<?= h(media_url($v['poster'])) ?>" alt="" loading="lazy"><?php endif; ?>
        <?php if ($v['event']): ?><span class="vg-tag"><?= h($v['event']) ?></span><?php endif; ?><span class="vg-play" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M7 4l13 8-13 8z"/></svg></span><?php if ($v['duration']): ?><span class="vg-dur"><?= h($v['duration']) ?></span><?php endif; ?></span>
      <span class="vg-body"><span class="h3"><?= h($v['title']) ?></span><span class="who"><?= h($v['speaker']) ?></span><span class="role"><?= h($v['role']) ?></span></span>
    </a>
  <?php endforeach; ?>
  </div>
<?php endif; ?>
</div></section>
