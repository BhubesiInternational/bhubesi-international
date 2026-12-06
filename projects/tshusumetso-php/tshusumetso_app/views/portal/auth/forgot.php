<div class="p-card p-auth-card">
  <h1 class="p-h1">Reset your password</h1>
  <?php if ($done): ?>
    <div class="p-flash p-flash-success" role="status">If that address has an account, we have emailed it a link to reset the password. The link works for 1 hour.</div>
    <p class="p-small p-muted">Nothing arrived after a few minutes? Check your spam folder, or email <?= e(COMPANY['email']) ?>.</p>
  <?php else: ?>
    <p class="p-muted">Enter your email address and we will send you a link to choose a new password.</p>
    <form method="post" action="/portal/forgot" class="p-form">
      <?= csrf_field() ?>
      <label class="p-field"><span>Email</span><input type="email" name="email" autocomplete="email" required autofocus></label>
      <button class="p-btn p-btn-block" type="submit">Send the link</button>
    </form>
  <?php endif; ?>
  <p class="p-auth-links"><a href="/portal/login">Back to sign in</a></p>
</div>
