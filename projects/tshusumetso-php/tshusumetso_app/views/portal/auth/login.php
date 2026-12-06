<div class="p-card p-auth-card">
  <h1 class="p-h1">Sign in</h1>
  <p class="p-muted">For Tshusumetso clients and staff.</p>
  <?php if ($error): ?><div class="p-flash p-flash-error" role="alert"><?= e($error) ?></div><?php endif; ?>
  <form method="post" action="/portal/login" class="p-form">
    <?= csrf_field() ?>
    <label class="p-field"><span>Email</span><input type="email" name="email" value="<?= e($email) ?>" autocomplete="username" required autofocus></label>
    <label class="p-field"><span>Password</span><input type="password" name="password" autocomplete="current-password" required></label>
    <button class="p-btn p-btn-block" type="submit">Sign in</button>
  </form>
  <p class="p-auth-links"><a href="/portal/forgot">Forgot your password?</a>
  <?php if (config('portal.allow_self_registration', false)): ?> · <a href="/portal/register">Create an account</a><?php endif; ?></p>
  <p class="p-small p-muted">New client? Start with the <a href="/onboarding">client onboarding form</a>. Once it is reviewed, we email you an invitation to this portal.</p>
</div>
