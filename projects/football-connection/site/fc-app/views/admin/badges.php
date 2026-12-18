<h1>Badges and ratings</h1><p class="lede">Badges recognise service and verified status. Each public profile’s tier follows its views. Legends are verified on the legends desk; businesses after a BizPortal check.</p>
<?= $err ? '<div class="flash bad">' . h($err) . '</div>' : '' ?>
<div class="split"><div class="card"><h2>Badges</h2><div class="table"><table><tbody>
<?php foreach ($badges as $b): ?><tr><td><b><?= h($b['name']) ?></b><br><small><?= h($b['description']) ?></small></td><td><?= h(ucfirst($b['tier'])) ?></td><td><?= (int)$b['n'] ?> awarded</td></tr><?php endforeach; ?>
</tbody></table></div>
<form method="post" class="form mt12"><?= csrf_field() ?><input type="hidden" name="act" value="new"><div class="grid2"><label>New badge<input name="name" maxlength="60"></label><label>Tier<select name="tier"><option>bronze</option><option>silver</option><option>gold</option><option>platinum</option></select></label><label class="full">Description<input name="description" maxlength="200"></label></div><button class="btn small ghost">Create badge</button></form></div>
<div class="card"><h2>Award a badge</h2><form method="post" class="form"><?= csrf_field() ?><input type="hidden" name="act" value="award"><label>Profile name<input name="profile" required maxlength="120" placeholder="Exact public name"></label><label>Badge<select name="badge"><?php foreach ($badges as $b): ?><option value="<?= (int)$b['id'] ?>"><?= h($b['name']) ?></option><?php endforeach; ?></select></label><button class="btn small">Award</button></form>
<h3 class="mt24">Recently awarded</h3><div class="table"><table><tbody>
<?php foreach ($awarded as $a): ?><tr><td><?= h($a['display_name']) ?></td><td><?= h($a['badge']) ?></td><td><?= action_btn('revoke', 'Remove', ['pbid' => $a['id']]) ?></td></tr><?php endforeach; ?>
</tbody></table></div></div></div>
<div class="card"><h2>Rating: most viewed profiles</h2><div class="table"><table><thead><tr><th>Profile</th><th>Type</th><th>Views</th><th>Tier</th><th>Verified</th></tr></thead><tbody>
<?php foreach ($top as $pr): ?><tr><td><?= h($pr['display_name']) ?></td><td><?= h(PROFILE_TYPES[$pr['type']] ?? '') ?></td><td><?= (int)$pr['views'] ?></td><td><?= h(tier_for((int)$pr['views'])) ?></td><td><?= $pr['type'] === 'legend' ? ($pr['verified'] ? 'Verified' : '—') : action_btn('verify', $pr['verified'] ? 'Verified ✓' : 'Mark verified', ['pid' => $pr['id']]) ?></td></tr><?php endforeach; ?>
</tbody></table></div></div>
