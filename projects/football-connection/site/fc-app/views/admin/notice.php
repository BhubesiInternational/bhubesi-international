<h1>Site notice</h1><p class="lede">A one-line banner at the top of every page (never on the memorial). Visitors can close it; a new message shows again.</p>
<?= $err ? '<div class="flash bad">' . h($err) . '</div>' : '' ?>
<form method="post" class="card form"><?= csrf_field() ?>
  <label class="check big"><input type="checkbox" name="active" value="1"<?= chk(!empty($n['active'])) ?>> Show the banner on the website</label>
  <label>Message <small>(up to 240 characters)</small><textarea name="text" rows="3" maxlength="240"><?= h($n['text']) ?></textarea></label>
  <div class="grid2"><label>Link <small>(optional)</small><input name="link" value="<?= h($n['link']) ?>" placeholder="/events or https://…"></label><label>Link text<input name="link_label" maxlength="40" value="<?= h($n['link_label']) ?>" placeholder="Read the update"></label></div>
  <label>Colour<select name="tone"><option value="info"<?= sel('info', $n['tone']) ?>>Black (general news)</option><option value="warn"<?= sel('warn', $n['tone']) ?>>Red (important)</option><option value="good"<?= sel('good', $n['tone']) ?>>Green (good news)</option></select></label>
  <div class="row"><button class="btn">Save notice</button></div>
  <p class="fine">Last changed <?= h(when($n['updated'] ?: null)) ?><?= $n['updated_by'] ? ' by ' . h($n['updated_by']) : '' ?>.</p>
</form>
