<p class="crumbs"><a href="/admin/videos">Videos</a> / <?= h($v['title'] ?: 'New') ?></p><h1><?= h($v['title'] ?: 'New video') ?></h1>
<?= $err ? '<div class="flash bad">' . h($err) . '</div>' : '' ?>
<?php if ($state): ?><p><em class="b <?= $state[0] === 'ok' ? 'ok' : 'red' ?>"><?= h($state[1]) ?></em><?php if ($state[0] === 'ok' && $v['published']): ?> · <a href="/gallery?v=<?= h($v['slug']) ?>" target="_blank" rel="noopener">See it in the gallery</a><?php endif; ?></p><?php endif; ?>
<form method="post" enctype="multipart/form-data" class="card form"><?= csrf_field() ?>
<div class="grid2">
  <label class="full">Title<input name="title" required maxlength="140" value="<?= h($v['title']) ?>"></label>
  <label>Speaker<input name="speaker" maxlength="160" value="<?= h($v['speaker']) ?>"></label>
  <label>Speaker’s role<input name="role" maxlength="200" value="<?= h($v['role']) ?>"></label>
  <label>Event<select name="event"><option value="">—</option><?php foreach ($events as $e): ?><option<?= sel($e, $v['event']) ?>><?= h($e) ?></option><?php endforeach; ?></select></label>
  <label>Or a new event name<input name="event_new" maxlength="40"></label>
  <label>Place<input name="place" maxlength="140" value="<?= h($v['place']) ?>"></label>
  <label>Date<input type="date" name="date" value="<?= h($v['date']) ?>"></label>
  <label>Duration <small>e.g. 2:45</small><input name="duration" maxlength="10" value="<?= h($v['duration']) ?>"></label>
  <label class="full">Description<textarea name="description" rows="3" maxlength="900"><?= h($v['description']) ?></textarea></label>
</div>
<fieldset class="mt12"><legend>The video</legend>
  <label class="check"><input type="radio" name="source" value="file"<?= chk($v['source'] === 'file') ?>> MP4 on this website</label>
  <div class="grid2">
    <label>Choose a file already in /media/videos<select name="existing"><option value="">—</option><?php foreach ($files as $f): ?><option value="<?= h($f) ?>"<?= sel($f, $v['file']) ?>><?= h(basename($f)) ?></option><?php endforeach; ?></select></label>
    <label>Or upload an MP4 <small>Up to <?= h(nice_bytes(max_upload())) ?>. Larger files: upload by FTP.</small><input type="file" name="video" accept="video/mp4"></label>
  </div>
  <?php if ($v['file'] && !media_exists($v['file'])): ?><p class="red-t">Expected file not found: <?= h($v['file']) ?></p><?php endif; ?>
  <label class="check"><input type="radio" name="source" value="link"<?= chk($v['source'] !== 'file') ?>> YouTube or Facebook link</label>
  <label>Link<input name="url" maxlength="500" value="<?= h($v['url']) ?>" placeholder="https://www.youtube.com/watch?v=…"></label>
</fieldset>
<fieldset class="mt12"><legend>Cover image</legend>
  <?php if ($v['poster'] && media_exists($v['poster'])): ?><img class="photo-prev" src="<?= h(media_url($v['poster'])) ?>" alt=""><?php endif; ?>
  <div class="grid2"><label>Choose a cover in /media/posters<select name="existing_poster"><option value="">—</option><?php foreach ($posters as $f): ?><option value="<?= h($f) ?>"<?= sel($f, $v['poster']) ?>><?= h(basename($f)) ?></option><?php endforeach; ?></select></label>
  <label>Or upload a cover<input type="file" name="poster" accept="image/jpeg,image/png,image/webp"></label></div>
</fieldset>
<label>Team note <small>Private. Why it is held back, what is missing.</small><textarea name="note" rows="2" maxlength="600"><?= h($v['note'] ?? '') ?></textarea></label>
<label class="check mt12"><input type="checkbox" name="published" value="1"<?= chk((bool)$v['published']) ?>> Show in the gallery</label>
<div class="row"><button class="btn">Save video</button></div>
</form>
<?php if ($v['id']): ?>
<form method="post" class="card danger form"><?= csrf_field() ?><input type="hidden" name="act" value="delete"><h2>Delete video</h2>
  <label class="check"><input type="checkbox" name="confirm" value="yes" required> Delete this video from the gallery</label>
  <label class="check"><input type="checkbox" name="drop_files" value="1"> Also delete its MP4 and cover from the server</label>
  <button class="btn small red">Delete</button></form>
<?php endif; ?>
