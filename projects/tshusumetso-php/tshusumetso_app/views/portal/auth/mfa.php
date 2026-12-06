<div class="p-card p-auth-card">
  <h1 class="p-h1">Two-factor sign-in</h1>
  <p class="p-muted">Enter the 6-digit code from your authenticator app.</p>
  <?php if ($error): ?><div class="p-flash p-flash-error" role="alert"><?= e($error) ?></div><?php endif; ?>
  <form method="post" action="/portal/mfa" class="p-form">
    <?= csrf_field() ?>
    <label class="p-field"><span>Code</span><input name="code" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9 ]{6,7}|[A-Za-z0-9]{4}-?[A-Za-z0-9]{4}" maxlength="10" required autofocus class="p-code-input"></label>
    <button class="p-btn p-btn-block" type="submit">Continue</button>
  </form>
  <details class="p-details"><summary>Lost your phone?</summary>
    <p class="p-small">Enter one of your recovery codes (format XXXX-XXXX) in the box above instead. If you have none, ask a Tshusumetso administrator to reset your two-factor sign-in.</p>
  </details>
  <p class="p-auth-links"><a href="/portal/login">Start again</a></p>
</div>
