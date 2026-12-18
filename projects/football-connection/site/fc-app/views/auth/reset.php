<?php require __DIR__ . '/_hero.php'; ?>
<section class="sect"><div class="wrap narrow">
  <?= err_box($err) ?>
  <form method="post" action="/reset-password" class="pform"><?= csrf_field() ?><input type="hidden" name="t" value="<?= h($t) ?>">
    <p class="muted">Account: <b><?= h($u['email']) ?></b></p>
    <?php if ($purpose !== 'reset'): ?><label>Your name<input name="name" maxlength="120" autocomplete="name" value="<?= h($u['name']) ?>"></label><?php endif; ?>
    <div class="row2"><label>New password <small>At least <?= MIN_PASSWORD_LENGTH ?> characters</small><input type="password" name="pw" required minlength="<?= MIN_PASSWORD_LENGTH ?>" autocomplete="new-password"></label><label>Repeat password<input type="password" name="pw2" required autocomplete="new-password"></label></div>
    <?php if ($u['popia_consent_at'] === ''): ?><label class="check"><input type="checkbox" name="popia" value="1" required> <span>I agree to how Football Connection looks after my information, as set out in the <a href="/privacy" target="_blank" rel="noopener">privacy notice</a>.</span></label><?php endif; ?>
    <div class="pactions"><button class="btn">Save password</button></div>
  </form>
</div></section>
