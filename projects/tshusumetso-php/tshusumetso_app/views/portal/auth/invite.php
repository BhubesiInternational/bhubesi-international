<div class="p-card p-auth-card">
  <h1 class="p-h1">Welcome to the portal</h1>
  <p class="p-muted">Set up your account for <strong><?= e($email) ?></strong>.</p>
  <?php if ($error): ?><div class="p-flash p-flash-error" role="alert"><?= e($error) ?></div><?php endif; ?>
  <form method="post" action="/portal/invite" class="p-form">
    <?= csrf_field() ?>
    <input type="hidden" name="token" value="<?= e($token) ?>">
    <label class="p-field"><span>Full name</span><input name="full_name" value="<?= e(post_str('full_name', 160) ?: $name) ?>" autocomplete="name" required maxlength="160"></label>
    <label class="p-field"><span>Choose a password</span><input type="password" name="password" autocomplete="new-password" required minlength="10"><small>At least 10 characters. A short sentence works well.</small></label>
    <label class="p-field"><span>Repeat the password</span><input type="password" name="password_confirm" autocomplete="new-password" required minlength="10"></label>
    <button class="p-btn p-btn-block" type="submit">Create my account</button>
  </form>
  <p class="p-small p-muted">By continuing you accept the <a href="/terms">terms of use</a> and our <a href="/privacy">privacy policy</a>.</p>
</div>
