<?php
/* The journey map. One road per path the member is on; the first open step is highlighted.
   Steps waiting on our team or a branch say so, so nobody wonders whether they missed something. */
$open = array_values(array_filter($tracks, fn($t) => !$t['complete']));
$doneAll = array_sum(array_column($tracks, 'done')); $totalAll = array_sum(array_column($tracks, 'total'));
$icon = ['done' => '✓', 'wait' => '…', 'now' => '→', 'next' => ''];
$word = ['done' => 'Done', 'wait' => 'Waiting for our team', 'now' => 'Your next step', 'next' => 'Coming up'];
?>
<section class="journey<?= $welcome ? ' is-welcome' : '' ?>" aria-labelledby="journey-h">
  <div class="journey-head">
    <div>
      <span class="eyebrow">Your journey map</span>
      <h2 id="journey-h"><?= $welcome ? 'Welcome. Here is your road.' : ($open ? 'Where you are' : 'You are all set') ?></h2>
      <p class="muted"><?= $open ? 'Each step unlocks the next. Steps marked “waiting” are with our team or your branch; we email you when they move.' : 'Every step is complete. Keep an eye on Updates for what is happening next.' ?></p>
    </div>
    <div class="journey-meter" role="img" aria-label="<?= $doneAll ?> of <?= $totalAll ?> steps done">
      <b><?= $doneAll ?><small>/<?= $totalAll ?></small></b><span>steps done</span>
      <i><em data-pct="<?= $totalAll ? round($doneAll / $totalAll * 100) : 0 ?>"></em></i>
    </div>
  </div>
  <?php if ($next): ?>
  <a class="journey-next" href="<?= h($next['href']) ?>"><span><small><?= h($next['track']) ?> · next step</small><b><?= h($next['label']) ?></b><em><?= h($next['hint']) ?></em></span><i aria-hidden="true">→</i></a>
  <?php endif; ?>
  <div class="tracks">
  <?php foreach ($tracks as $t): ?>
    <details class="track<?= $t['complete'] ? ' complete' : '' ?>"<?= $t['complete'] && $open ? '' : ' open' ?>>
      <summary><b><?= h($t['title']) ?></b><span><?= $t['complete'] ? 'Complete' : $t['done'] . ' of ' . $t['total'] ?></span></summary>
      <ol class="steps-map">
      <?php foreach ($t['steps'] as $i => $s): ?>
        <li class="st-<?= h($s['state']) ?>"<?= $s['state'] === 'now' ? ' aria-current="step"' : '' ?>>
          <span class="dot" aria-hidden="true"><?= $icon[$s['state']] ?: $i + 1 ?></span>
          <div><b><?php if ($s['href'] !== '' && $s['state'] !== 'done' && $s['state'] !== 'next'): ?><a href="<?= h($s['href']) ?>"><?= h($s['label']) ?></a><?php else: ?><?= h($s['label']) ?><?php endif; ?></b>
            <small><span class="vh"><?= h($word[$s['state']]) ?>: </span><?= h($s['hint']) ?></small>
            <?php if ($s['state'] === 'wait'): ?><span class="pbadge wait">Waiting</span><?php endif; ?></div>
        </li>
      <?php endforeach; ?>
      </ol>
    </details>
  <?php endforeach; ?>
  </div>
</section>
