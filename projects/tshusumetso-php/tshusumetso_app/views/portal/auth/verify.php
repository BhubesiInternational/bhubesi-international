<div class="p-card p-auth-card">
  <h1 class="p-h1">Check your email</h1>
  <p class="p-muted">We sent a 6-digit code to <strong><?= e($email) ?></strong>. It works for 15 minutes.</p>
  <?php if ($error): ?><div class="p-flash p-flash-error" role="alert"><?= e($error) ?></div><?php endif; ?>
  <form method="post" action="/portal/verify" class="p-form">
    <?= csrf_field() ?>
    <label class="p-field"><span>Code</span><input name="code" inputmode="numeric" autocomplete="one-time-code" maxlength="7" required autofocus class="p-code-input"></label>
    <button class="p-btn p-btn-block" type="submit">Verify</button>
  </form>
  <p class="p-auth-links"><a href="/portal/register">Use a different address</a></p>
</div>
