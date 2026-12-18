<section class="page-hero"><div class="wrap"><h1>Membership <span>check</span></h1></div></section>
<section class="sect"><div class="wrap narrow">
<?php if (!$m): ?><div class="pflash bad">This card number is not recognised.</div>
<?php else: ?>
<div class="pcard"><div class="phead"><span class="pav ini"><?= h(mb_strtoupper(mb_substr($m['shown'], 0, 1))) ?></span><div><h2><?= h($m['shown']) ?></h2><p class="muted"><?= h($c) ?></p></div></div>
  <p><?= $m['active'] ? status_badge('active') . ' Active Football Connection member' : status_badge('suspended', 'Not active') . ' Not currently active' ?></p>
  <?php if ($m['branches']): ?><dl class="kv"><?php foreach ($m['branches'] as $b): ?><dt><?= $b['role'] === 'branch_exec' ? 'Executive' : 'Member' ?></dt><dd><?= h($b['name']) ?></dd><?php endforeach; ?></dl><?php endif; ?>
  <p class="muted">Checked <?= h(date('j M Y, H:i')) ?></p></div>
<?php endif; ?>
</div></section>
