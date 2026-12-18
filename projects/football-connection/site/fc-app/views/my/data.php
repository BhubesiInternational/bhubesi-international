<?php require __DIR__ . '/_hero.php'; ?>
<div class="pbody"><div class="wrap">
<?= err_box($err) ?>
<div class="pgrid two">
  <form method="post" action="/my/data" class="pcard pform wide"><?= csrf_field() ?><input type="hidden" name="act" value="details"><h3>Private details</h3><p class="muted">Only you and our team can see these.</p>
    <label>Full name<input name="name" maxlength="120" value="<?= h($u['name']) ?>"></label>
    <div class="row2"><label>Mobile<input name="phone" maxlength="20" value="<?= h($u['phone']) ?>"></label><label>WhatsApp<input name="whatsapp" maxlength="20" value="<?= h($u['whatsapp']) ?>"></label></div>
    <div class="row2"><label>Area<input name="city" maxlength="80" value="<?= h($u['city']) ?>"></label><label>Club<input name="club" maxlength="80" value="<?= h($u['club']) ?>"></label></div>
    <dl class="kv"><dt>Email</dt><dd><?= h($u['email']) ?></dd><dt>Date of birth</dt><dd><?= h(fdate($u['dob'])) ?></dd><dt>Joined</dt><dd><?= h(when($u['created'], false)) ?></dd><dt>Privacy consent</dt><dd><?= h(when($u['popia_consent_at'])) ?></dd></dl>
    <label class="check"><input type="checkbox" name="updates" value="1"<?= chk($u['updates_opt_in']) ?>> <span>Email me news about events, opportunities and programmes</span></label>
    <button class="btn">Save</button></form>
  <div class="pcard"><h3>Download everything</h3><p>Get a copy of all the information we hold about you, as a file you can open.</p><a class="btn ghost" href="/my/data/export">Download my data</a>
    <h3 class="u-mt14">Change password</h3>
    <form method="post" action="/my/data" class="pform wide"><?= csrf_field() ?><input type="hidden" name="act" value="password"><label>Current password<input type="password" name="current" required autocomplete="current-password"></label><label>New password<input type="password" name="pw" required minlength="<?= MIN_PASSWORD_LENGTH ?>" autocomplete="new-password"></label><label>Repeat<input type="password" name="pw2" required autocomplete="new-password"></label><button class="btn ghost">Change password</button></form></div>
</div>
<?php if ($u['is_minor']): ?>
<div class="section-h" id="guardian"><h2>Parent or guardian</h2></div>
<form method="post" action="/my/data" class="pcard pform wide"><?= csrf_field() ?><input type="hidden" name="act" value="guardian">
  <p><?= $u['guardian_consent_at'] ? status_badge('approved') . ' Approved on ' . h(when($u['guardian_consent_at'], false)) : status_badge('pending') . ' Waiting for approval' ?></p>
  <div class="row2"><label>Name<input name="g_name" maxlength="120" value="<?= h($u['guardian_name']) ?>"></label><label>Email<input type="email" name="g_email" value="<?= h($u['guardian_email']) ?>"></label></div>
  <label>Mobile<input name="g_phone" maxlength="20" value="<?= h($u['guardian_phone']) ?>"></label>
  <?php if (!$u['guardian_consent_at']): ?><button class="btn">Send the approval email again</button><?php endif; ?>
</form>
<?php endif; ?>
<div class="section-h"><h2>Private documents</h2></div>
<div class="pcard">
  <p class="muted">Consent forms or identification, if our team asks for them (for example to verify a branch executive or a rights request). Stored outside the public website; only you and our team can open them.</p>
  <?php if ($docs): ?><div class="ptable"><table><tbody><?php foreach ($docs as $d): ?><tr><td><?= h($d['label']) ?></td><td><?= h(when($d['created'], false)) ?></td><td><a href="/my/files/<?= (int)$d['id'] ?>">Open</a></td><td><form method="post" action="/my/data" class="inline"><?= csrf_field() ?><input type="hidden" name="act" value="doc_del"><input type="hidden" name="id" value="<?= (int)$d['id'] ?>"><button class="btn small ghost">Remove</button></form></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
  <form method="post" action="/my/data" enctype="multipart/form-data" class="pform wide"><?= csrf_field() ?><input type="hidden" name="act" value="doc"><div class="row2"><label>What is it?<input name="label" maxlength="80" placeholder="e.g. Signed consent form"></label><label>File (PDF, JPG or PNG)<input type="file" name="file" accept="application/pdf,image/jpeg,image/png"></label></div><button class="btn ghost">Upload privately</button></form>
</div>
<div class="section-h"><h2>Delete my account</h2></div>
<form method="post" action="/my/data" class="pcard pform wide" data-confirm="Request deletion?"><?= csrf_field() ?><input type="hidden" name="act" value="delete">
  <?php if ($u['delete_requested_at']): ?><p><?= status_badge('pending') ?> You asked for deletion on <?= h(when($u['delete_requested_at'], false)) ?>. We will email you when it is done.</p>
  <?php else: ?><p>We will delete your account, profile, roles and documents within 30 days. A few records we must keep by law (for example a log that we deleted your data) are kept without your contact details.</p>
  <label class="check"><input type="checkbox" name="confirm" value="1"> <span>I understand this cannot be undone</span></label><button class="btn ghost">Request deletion</button><?php endif; ?>
</form>
</div></div>
