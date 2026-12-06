<div class="p-card p-auth-card">
  <h1 class="p-h1">Choose a new password</h1>
  <?php if ($error): ?><div class="p-flash p-flash-error" role="alert"><?= e($error) ?></div><?php endif; ?>
  <form method="post" action="/portal/reset" class="p-form">
    <?= csrf_field() ?>
    <input type="hidden" name="token" value="<?= e($token) ?>">
    <label class="p-field"><span>New password</span><input type="password" name="password" autocomplete="new-password" required minlength="10" autofocus><small>At least 10 characters.</small></label>
    <label class="p-field"><span>Repeat the password</span><input type="password" name="password_confirm" autocomplete="new-password" required minlength="10"></label>
    <button class="p-btn p-btn-block" type="submit">Save the new password</button>
  </form>
</div>
