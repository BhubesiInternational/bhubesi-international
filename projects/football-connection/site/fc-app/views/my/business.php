<?php require __DIR__ . '/_hero.php'; $new = count(array_filter($quotes, fn($x) => $x['status'] === 'new')); ?>
<div class="pbody"><div class="wrap">
<?= err_box($err) ?>
<div class="section-h"><h2>Quote requests<?= $new ? ' (' . $new . ' new)' : '' ?></h2><a class="btn small ghost" href="/marketplace/<?= h($pr['slug']) ?>">View my storefront</a></div>
<?php if (!$quotes): ?><p class="empty">No requests yet. They also arrive in your email.</p><?php else: ?><div class="ptable"><table><thead><tr><th>From</th><th>About</th><th>Message</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($quotes as $qq): ?><tr><td><?= h($qq['name'] ?? 'Member') ?><br><a href="mailto:<?= h($qq['email'] ?? '') ?>"><?= h($qq['email'] ?? '') ?></a><?php if ($qq['quote_contact']): ?><br><a href="<?= h(wa_link($qq['quote_contact'], 'Sawubona, about your quote request on Football Connection: ' . $qq['title'])) ?>" target="_blank" rel="noopener">WhatsApp</a><?php endif; ?></td><td><?= h($qq['title']) ?></td><td><?= nl2br(h($qq['message'])) ?><br><small class="muted"><?= h(when($qq['created'])) ?></small></td><td><?= status_badge($qq['status'] === 'new' ? 'new' : $qq['status']) ?></td>
<td><form method="post" action="/my/business" class="pactions"><?= csrf_field() ?><input type="hidden" name="act" value="quote"><input type="hidden" name="qid" value="<?= (int)$qq['id'] ?>"><button class="btn small ghost" name="status" value="replied">Mark replied</button><button class="btn small ghost" name="status" value="closed">Close</button></form></td></tr><?php endforeach; ?>
</tbody></table></div><?php endif; ?>

<div class="section-h"><h2><?= $edit ? 'Edit listing' : 'Add a listing' ?></h2><span class="muted"><?= count($listings) ?> of <?= MAX_LISTINGS ?> listings</span></div>
<form method="post" action="/my/business" enctype="multipart/form-data" class="pcard pform wide"><?= csrf_field() ?><input type="hidden" name="act" value="listing"><input type="hidden" name="lid" value="<?= (int)($edit['id'] ?? 0) ?>">
  <div class="row2"><label>What you offer<input name="title" required maxlength="120" value="<?= h($edit['title'] ?? '') ?>" placeholder="e.g. Branch event catering, up to 200 people"></label>
  <label>Category<select name="category"><?php foreach (LISTING_CATS as $c): ?><option<?= sel($c, $edit['category'] ?? '') ?>><?= h($c) ?></option><?php endforeach; ?></select></label></div>
  <div class="row2"><label>Price guide <small>Optional, e.g. “From R85 per plate”</small><input name="price_text" maxlength="80" value="<?= h($edit['price_text'] ?? '') ?>"></label><label>Area served<input name="area" maxlength="80" value="<?= h($edit['area'] ?? $pr['city']) ?>"></label></div>
  <label>Details<textarea name="description" rows="4" maxlength="1500"><?= h($edit['description'] ?? '') ?></textarea></label>
  <label>Photo <small>Optional. JPG, PNG or WebP.</small><input type="file" name="photo" accept="image/jpeg,image/png,image/webp"></label>
  <div class="pactions"><button class="btn"><?= $edit ? 'Save listing' : 'Add listing' ?></button><?php if ($edit): ?><a href="/my/business">Cancel</a><?php endif; ?></div></form>
<?php if ($listings): ?><div class="ptable u-mt14"><table><thead><tr><th>Listing</th><th>Category</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($listings as $l): ?><tr><td><?= h($l['title']) ?><br><small class="muted"><?= h($l['price_text']) ?></small></td><td><?= h($l['category']) ?></td><td><?= status_badge($l['status'] === 'active' ? 'active' : 'paused') ?></td>
<td><form method="post" action="/my/business" class="pactions"><?= csrf_field() ?><input type="hidden" name="act" value="lstatus"><input type="hidden" name="lid" value="<?= (int)$l['id'] ?>"><a class="btn small ghost" href="/my/business?edit=<?= (int)$l['id'] ?>">Edit</a><?php if ($l['status'] === 'active'): ?><button class="btn small ghost" name="status" value="paused">Pause</button><?php else: ?><button class="btn small ghost" name="status" value="active">Show</button><?php endif; ?><button class="btn small ghost" name="status" value="removed">Delete</button></form></td></tr><?php endforeach; ?>
</tbody></table></div><?php endif; ?>

<div class="section-h"><h2>Business profile</h2></div>
<form method="post" action="/my/business" enctype="multipart/form-data" class="pcard pform wide"><?= csrf_field() ?><input type="hidden" name="act" value="profile">
  <div class="phead"><?= avatar_html($pr, 'pav big') ?><label>Logo<input type="file" name="logo" accept="image/jpeg,image/png,image/webp"></label></div>
  <div class="row2"><label>Business name<input name="display_name" maxlength="120" value="<?= h($pr['display_name']) ?>"></label><label>One line<input name="headline" maxlength="140" value="<?= h($pr['headline']) ?>"></label></div>
  <div class="row2"><label>Area<input name="city" maxlength="80" value="<?= h($pr['city']) ?>"></label><label>Website<input name="website" maxlength="200" value="<?= h($pr['website']) ?>" placeholder="https://"></label></div>
  <label>WhatsApp for customers <small>Shown as a button on your storefront</small><input name="whatsapp_public" maxlength="20" value="<?= h($pr['whatsapp_public']) ?>"></label>
  <label>About the business<textarea name="bio" rows="4" maxlength="1500"><?= h($pr['bio']) ?></textarea></label>
  <dl class="kv"><dt>CIPC number</dt><dd><?= h($pr['cipc'] ?: 'Not provided') ?> <?= $pr['verified'] ? '<span class="verified">Verified</span>' : '' ?></dd></dl>
  <label class="check"><input type="checkbox" name="hide" value="1"<?= chk($pr['status'] === 'hidden') ?>> <span>Hide my business from the marketplace for now</span></label>
  <button class="btn">Save profile</button></form>
</div></div>
