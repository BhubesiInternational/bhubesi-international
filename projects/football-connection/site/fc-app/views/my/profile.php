<?php require __DIR__ . '/_hero.php'; ?>
<div class="pbody"><div class="wrap">
<?= err_box($err) ?>
<?php if ($u['is_minor']): ?><div class="pflash info">Members under 18 cannot have a public profile. Your details stay private.</div><?php endif; ?>
<form method="post" action="/my/profile" enctype="multipart/form-data" class="pform"><?= csrf_field() ?>
  <div class="phead"><?= avatar_html($pr, 'pav big') ?><div><label>Photo <small>Square works best. JPG, PNG or WebP.</small><input type="file" name="photo" accept="image/jpeg,image/png,image/webp"></label><?php if ($pr['avatar']): ?><label class="check"><input type="checkbox" name="remove_photo" value="1"> Remove my photo</label><?php endif; ?></div></div>
  <div class="row2"><label>Name shown<input name="display_name" maxlength="80" value="<?= h($pr['display_name']) ?>"></label><label>One line about you<input name="headline" maxlength="140" placeholder="e.g. Ghost since 1995, Diepkloof" value="<?= h($pr['headline']) ?>"></label></div>
  <div class="row2"><label>Area<input name="city" maxlength="80" value="<?= h($pr['city']) ?>"></label><label>Club<input name="club" maxlength="80" value="<?= h($pr['club']) ?>"></label></div>
  <label>About you<textarea name="bio" rows="5" maxlength="1200"><?= h($pr['bio']) ?></textarea></label>
  <?php if (!$u['is_minor']): ?>
  <fieldset><legend>Visibility</legend>
    <label class="check"><input type="checkbox" name="publish" value="1"<?= chk($pr['status'] === 'published') ?>> <span>Show my profile in the member directory</span></label>
    <label class="check"><input type="checkbox" name="show_wa" value="1"<?= chk($pr['whatsapp_public']) ?>> <span>Show a “Message on WhatsApp” button on my profile</span></label>
    <label>WhatsApp number for that button<input name="whatsapp" maxlength="20" value="<?= h($pr['whatsapp_public'] ?: $u['whatsapp']) ?>"></label>
  </fieldset><?php endif; ?>
  <div class="pactions"><button class="btn">Save profile</button><?php if ($pr['status'] === 'published' && $pr['slug']): ?><a class="btn ghost" href="/people/<?= h($pr['slug']) ?>">View my public profile</a><?php endif; ?></div>
</form>
</div></div>
