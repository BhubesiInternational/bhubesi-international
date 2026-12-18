<p class="crumbs"><a href="/admin/legends">Legends</a> / <?= h($l['display_name'] ?: 'New') ?></p><h1><?= h($l['display_name'] ?: 'New legend') ?> <?= $l['id'] ? badge($l['status']) : '' ?></h1>
<?= $err ? '<div class="flash bad">' . h($err) . '</div>' : '' ?>
<form method="post" enctype="multipart/form-data" class="card form"><?= csrf_field() ?><input type="hidden" name="act" value="save">
<div class="grid2">
  <?php foreach (['display_name' => 'Name', 'nickname' => 'Nickname', 'position' => 'Position', 'years_active' => 'Years at the club', 'club' => 'Club', 'headline' => 'One line'] as $k => $lab): ?><label><?= $lab ?><input name="<?= $k ?>" maxlength="140" value="<?= h($l[$k]) ?>"<?= $k === 'display_name' ? ' required' : '' ?>></label><?php endforeach; ?>
  <label class="full">Honours<input name="honours" maxlength="400" value="<?= h($l['honours']) ?>"></label>
  <label class="full">Their story (public)<textarea name="bio" rows="6" maxlength="3000"><?= h($l['bio']) ?></textarea></label>
  <label class="full">Research notes and sources (private, never shown)<textarea name="research_note" rows="4" maxlength="2000"><?= h($l['research_note']) ?></textarea></label>
  <label>Photo <small>Only with written permission</small><?php if ($l['avatar'] && media_exists($l['avatar'])): ?><img class="thumb" src="<?= h(media_url($l['avatar'])) ?>" alt=""><?php endif; ?><input type="file" name="photo" accept="image/jpeg,image/png,image/webp"></label>
  <label>Text approved by <small>Required to publish, e.g. “The legend, by phone, 12 Jan 2027” or “His daughter, by email”</small><input name="approved_by_subject" maxlength="160" value="<?= h($l['approved_by_subject']) ?>"></label>
  <label>Status<select name="status"><?php foreach (LEGEND_STATUSES as $k => $lab): ?><option value="<?= $k ?>"<?= sel($k, $l['status']) ?>><?= h($lab) ?></option><?php endforeach; ?></select></label>
  <label class="check"><input type="checkbox" name="verified" value="1"<?= chk((bool)$l['verified']) ?>> Career verified (shows the Verified badge)</label>
</div>
<div class="row"><button class="btn">Save</button><?php if ($l['slug']): ?><a class="btn ghost" href="/legends/<?= h($l['slug']) ?>" target="_blank" rel="noopener"><?= $l['status'] === 'published' ? 'View' : 'Preview' ?></a><?php endif; ?></div>
</form>
<?php if ($l['id']): ?>
<div class="card"><h2>Representatives</h2>
  <?php if (!$reps): ?><p class="fine">No legend, family member or agent is linked yet. Link them from Approvals when they contact the legends desk.</p><?php endif; ?>
  <?php foreach ($reps as $r): ?><p><?= h($r['name']) ?> · <?= h($r['email']) ?> <?= badge($r['status']) ?><br><small><?= h($r['detail']) ?></small></p><?php endforeach; ?>
  <p class="fine">If this legend has passed on, send them to the memorial committee.</p>
  <?= action_btn('memorial', 'Nominate for the memorial') ?>
</div>
<?php endif; ?>
