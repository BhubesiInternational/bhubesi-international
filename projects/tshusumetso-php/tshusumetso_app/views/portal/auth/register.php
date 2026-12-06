<div class="p-card p-auth-card">
  <h1 class="p-h1">Create your account</h1>
  <?php if ($error): ?><div class="p-flash p-flash-error" role="alert"><?= e($error) ?></div><?php endif; ?>
  <form method="post" action="/portal/register" class="p-form">
    <?= csrf_field() ?>
    <label class="p-field"><span>Full name</span><input name="full_name" value="<?= e($old['full_name']) ?>" autocomplete="name" required maxlength="160"></label>
    <label class="p-field"><span>Work email</span><input type="email" name="email" value="<?= e($old['email']) ?>" autocomplete="email" required></label>
    <label class="p-field"><span>Password</span><input type="password" name="password" autocomplete="new-password" required minlength="10"><small>At least 10 characters.</small></label>
    <label class="p-field"><span>Repeat the password</span><input type="password" name="password_confirm" autocomplete="new-password" required minlength="10"></label>
    <button class="p-btn p-btn-block" type="submit">Continue</button>
  </form>
  <p class="p-auth-links">Already registered? <a href="/portal/login">Sign in</a></p>
</div>
