<?php require __DIR__ . '/_hero.php'; ?>
<div class="pbody"><div class="wrap">
<div class="stats"><?php foreach ($stats as $l => $n): ?><div class="stat"><b><?= h(safe_count($n)) ?></b><span><?= h($l) ?></span></div><?php endforeach; ?></div>
<div class="section-h"><h2>Members by region</h2></div>
<div class="ptable"><table><thead><tr><th>Region</th><th>Branch members on the platform</th></tr></thead><tbody><?php foreach ($regions as $r): ?><tr><td><?= h($r['region'] ?: 'Not set') ?></td><td><?= h(safe_count((int)$r['n'])) ?></td></tr><?php endforeach; ?></tbody></table></div>
<p class="muted u-mt14">To protect members, any figure below <?= SMALL_COUNT ?> is shown as “fewer than <?= SMALL_COUNT ?>”.</p>
<div class="section-h"><h2>Your opportunities and programmes</h2><a class="btn small" href="/my/opportunities">Post an opportunity</a></div>
<?php if (!$opps): ?><p class="empty">Nothing posted yet.</p><?php else: ?><div class="ptable"><table><tbody><?php foreach ($opps as $o): ?><tr><td><?= h($o['title']) ?></td><td><?= h(OPP_CATS[$o['category']] ?? '') ?></td><td><?= status_badge($o['status']) ?></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
<div class="pcard u-mt14"><h3>Sponsorship and programme packages</h3><p>Packages are tailored to each partner and shared in conversation with our founders, not published. Contact <a href="mailto:<?= h(OWNER_EMAIL) ?>"><?= h(OWNER_EMAIL) ?></a>.</p></div>
</div></div>
