<h1>Activity</h1><p class="lede">Every sign-in and change on the platform, newest first (latest 500).</p>
<form class="search" method="get"><input name="q" type="search" placeholder="Search by person, action or detail" value="<?= h($qs) ?>"><button class="btn ghost">Search</button></form>
<div class="card"><div class="table"><table><thead><tr><th>When</th><th>Who</th><th>What</th><th>Detail</th><th>IP address</th></tr></thead><tbody>
<?php if (!$rows): ?><tr><td colspan="5">Nothing recorded yet.</td></tr><?php endif; ?>
<?php foreach ($rows as $r): ?><tr<?= in_array($r['action'], ACTIVITY_WARN, true) ? ' class="warnrow"' : '' ?>><td><?= h(when($r['t'])) ?></td><td><?= h($r['who']) ?></td><td><?= h(ucfirst(str_replace(['.', '_'], [': ', ' '], $r['action']))) ?></td><td><?= h($r['detail']) ?></td><td><?= h($r['ip']) ?></td></tr><?php endforeach; ?>
</tbody></table></div></div>
