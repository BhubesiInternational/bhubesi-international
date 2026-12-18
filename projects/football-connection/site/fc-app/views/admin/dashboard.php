<h1>Sawubona<?= h($first) ?></h1><p class="lede">Everything waiting for a decision, and how the platform is growing.</p>
<div class="tiles"><?php foreach ($tiles as [$href, $num, $label, $sub]): ?><a class="tile" href="<?= h($href) ?>"><b><?= (int)$num ?></b><span><?= h($label) ?></span><small><?= h($sub) ?></small></a><?php endforeach; ?></div>
<div class="card"><h2>Platform at a glance</h2><div class="table"><table class="kv"><tbody>
<?php foreach ($stats as $k => $v): ?><tr><td><?= h($k) ?></td><td><b><?= number_format($v) ?></b></td></tr><?php endforeach; ?>
</tbody></table></div></div>
<div class="card"><h2>How decisions are shared</h2><ul class="plain">
  <li><b>Owner (<?= h(OWNER_EMAIL) ?>):</b> everything. Only the owner approves partners and legends, manages the team and reads the activity log.</li>
  <li><b>Moderators:</b> branch executives, businesses, branches, members, the memorial committee, moderation, rights and badges.</li>
  <li><b>Editors:</b> gallery videos, the site notice and legend profiles.</li>
  <li><b>Branch executives</b> approve their own members from their member space. Where a branch has no executive yet, moderators do.</li>
</ul></div>
