<?php require __DIR__ . '/_hero.php'; ?>
<div class="pbody"><div class="wrap">
<?= err_box($err) ?>
<form method="post" action="/my/opportunities" class="pcard pform wide"><?= csrf_field() ?>
  <div class="row2"><label>Posted by<select name="profile"><?php foreach ($profiles as $p): ?><option value="<?= (int)$p['id'] ?>"><?= h($p['display_name']) ?></option><?php endforeach; ?></select></label>
  <label>Type<select name="category"><?php foreach (OPP_CATS as $k => $l): ?><option value="<?= h($k) ?>"><?= h($l) ?></option><?php endforeach; ?></select></label></div>
  <label>Title<input name="title" required maxlength="140"></label>
  <div class="row2"><label>Where<input name="location" maxlength="120"></label><label>Closing date<input type="date" name="deadline" min="<?= today() ?>"></label></div>
  <label>Details and how to apply<textarea name="description" rows="5" maxlength="3000"></textarea></label>
  <button class="btn">Post opportunity</button></form>
<?php if ($mine): ?><div class="ptable u-mt14"><table><thead><tr><th>Title</th><th>By</th><th>Closes</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($mine as $o): ?><tr><td><?= h($o['title']) ?></td><td><?= h($o['display_name']) ?></td><td><?= h(fdate($o['deadline']) ?: '—') ?></td><td><?= status_badge($o['status']) ?></td><td><form method="post" action="/my/opportunities" class="inline"><?= csrf_field() ?><input type="hidden" name="act" value="status"><input type="hidden" name="oid" value="<?= (int)$o['id'] ?>"><button class="btn small ghost" name="status" value="<?= $o['status'] === 'open' ? 'closed' : 'open' ?>"><?= $o['status'] === 'open' ? 'Close' : 'Reopen' ?></button></form></td></tr><?php endforeach; ?>
</tbody></table></div><?php endif; ?>
</div></div>
