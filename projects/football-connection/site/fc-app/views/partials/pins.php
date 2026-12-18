<?php /* Facebook posts the team pinned to this page (Management → Updates). */ if (!empty($pins)): ?>
<div class="pins">
<?php foreach ($pins as $pin): ?>
  <figure class="pin" data-fb-post="<?= h($pin['url']) ?>" data-kind="<?= h($pin['kind']) ?>">
    <?php if ($pin['title']): ?><figcaption><?= h($pin['title']) ?></figcaption><?php endif; ?>
    <a class="fb-fallback" href="<?= h($pin['url']) ?>" target="_blank" rel="noopener"><span><b><?= $pin['kind'] === 'video' ? 'Watch on Facebook' : 'Read on Facebook' ?></b><small><?= h($pin['title'] ?: 'Football Connection') ?></small></span></a>
  </figure>
<?php endforeach; ?>
</div>
<?php endif; ?>
