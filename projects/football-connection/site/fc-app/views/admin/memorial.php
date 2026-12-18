<p class="crumbs"><a href="/admin/memorial">Memorial</a> / <?= h($m['name']) ?></p><h1><?= h($m['name']) ?> <?= badge($m['status']) ?></h1>
<?= $err ? '<div class="flash bad">' . h($err) . '</div>' : '' ?>
<div class="split">
<form method="post" enctype="multipart/form-data" class="card form"><?= csrf_field() ?>
<div class="grid2">
  <label class="full">Name<input name="name" maxlength="120" value="<?= h($m['name']) ?>"></label>
  <label>They were<select name="kind"><?php foreach (MEMORIAL_KINDS as $k => $lab): ?><option value="<?= $k ?>"<?= sel($k, $m['kind']) ?>><?= h($lab) ?></option><?php endforeach; ?></select></label>
  <label>Club<input name="club" maxlength="80" value="<?= h($m['club']) ?>"></label>
  <label>Branch<input name="branch" maxlength="120" value="<?= h($m['branch']) ?>"></label>
  <label>Born<input name="born" maxlength="40" value="<?= h($m['born']) ?>"></label>
  <label>Date they passed <small>Used for the anniversary remembrance on the home page</small><input type="date" name="passed" value="<?= h($m['passed']) ?>"></label>
  <label>Shown as<input name="passed_text" maxlength="160" value="<?= h($m['passed_text']) ?>"></label>
  <label class="full">Tribute<textarea name="tribute" rows="8" maxlength="4000"><?= h($m['tribute']) ?></textarea></label>
  <label>Photo <small><?= str_starts_with($m['photo'], 'private/') ? 'Private until approved' : '' ?></small><?php if ($m['photo']): ?><img class="photo-prev" src="/admin/memorial/<?= (int)$m['id'] ?>/photo" alt=""><span class="check"><input type="checkbox" name="remove_photo" value="1"> Remove photo</span><?php endif; ?><input type="file" name="photo" accept="image/jpeg,image/png,image/webp"></label>
  <label class="check"><input type="checkbox" name="family_ok" value="1"<?= chk((bool)$m['family_ok']) ?>> The family has agreed to this tribute</label>
  <label>Committee decision<select name="status"><?php foreach (MEMORIAL_STATUSES as $k => $lab): ?><option value="<?= $k ?>"<?= sel($k, $m['status']) ?>><?= h($lab) ?></option><?php endforeach; ?></select></label>
  <label class="full">Committee notes <small>Shared with the person who nominated, if declined</small><textarea name="decision_note" rows="3" maxlength="1000"><?= h($m['decision_note']) ?></textarea></label>
</div>
<div class="row"><button class="btn">Save</button><?php if ($m['status'] === 'approved'): ?><a class="btn ghost" href="/memorial/<?= h($m['slug']) ?>" target="_blank" rel="noopener">View tribute</a><?php endif; ?></div>
</form>
<div class="card"><h2>Nomination</h2><div class="table"><table class="kv"><tbody>
  <tr><td>Submitted by</td><td><?= h($m['submitter_name']) ?><br><?= h($m['submitter_email']) ?> <?= h($m['submitter_phone']) ?></td></tr>
  <tr><td>Relationship</td><td><?= h($m['relationship']) ?></td></tr>
  <tr><td>Family knows</td><td><?= $m['family_ok'] ? 'Yes' : 'Not confirmed' ?></td></tr>
  <tr><td>Evidence</td><td><?= h($m['evidence'] ?: '—') ?></td></tr>
  <tr><td>Received</td><td><?= h(when($m['created'])) ?></td></tr>
  <tr><td>Decision</td><td><?= h($m['decided_by'] ?: '—') ?></td></tr>
  <tr><td>Approved messages</td><td><?= $msgs ?></td></tr>
</tbody></table></div>
<h3>Before approving</h3><ul class="plain"><li>Is the person connected to supporters, a branch, a club or the game?</li><li>Have we confirmed the details (dates, spelling, club) with the family or a branch?</li><li>Does the family agree? If not sure, contact them first.</li><li>Is the photo one the family is happy to see published?</li></ul></div>
</div>
