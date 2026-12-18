<?php require __DIR__ . '/_hero.php'; ?>
<div class="pbody"><div class="wrap">
<?= err_box($err) ?>
<?php if ($mine): ?><div class="ptable"><table><thead><tr><th>Asset</th><th>Type</th><th>Use</th><th>Status</th><th>Reviewer’s note</th></tr></thead><tbody>
<?php foreach ($mine as $r): ?><tr><td><?= h($r['title']) ?><?= $r['file'] ? '<br><a href="/my/files/' . (int)$r['id'] . '?k=rights">Attachment</a>' : '' ?></td><td><?= h(ASSET_TYPES[$r['asset_type']] ?? '') ?></td><td><?= h($r['usage_scope']) ?></td><td><?= status_badge($r['status']) ?></td><td><?= h($r['reviewer_notes']) ?></td></tr><?php endforeach; ?>
</tbody></table></div><?php endif; ?>
<form method="post" action="/my/rights" enctype="multipart/form-data" class="pcard pform wide u-mt14"><?= csrf_field() ?><h3>New request</h3>
  <div class="row2"><label>What do you want to use?<input name="title" required maxlength="140" placeholder="e.g. Legends Unite video of a legend's address"></label><label>Type<select name="asset_type"><?php foreach (ASSET_TYPES as $k => $l): ?><option value="<?= h($k) ?>"><?= h($l) ?></option><?php endforeach; ?></select></label></div>
  <div class="row2"><label>Where will it be used?<input name="usage_scope" maxlength="300" placeholder="e.g. Branch Facebook page, documentary trailer"></label><label>Territory<input name="territory" maxlength="120" placeholder="e.g. South Africa, worldwide online"></label></div>
  <label>Details<textarea name="description" rows="4" maxlength="2000"></textarea></label>
  <label>Attach a sample or permission letter <small>Optional. Stored privately.</small><input type="file" name="file"></label>
  <button class="btn">Submit request</button></form>
</div></div>
