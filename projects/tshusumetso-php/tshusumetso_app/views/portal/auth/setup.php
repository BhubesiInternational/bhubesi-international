<div class="p-card p-auth-card">
  <h1 class="p-h1">Set up the portal</h1>
  <p class="p-muted">Create the first administrator. This page disappears once an administrator exists.</p>
  <?php if ($error): ?><div class="p-flash p-flash-error" role="alert"><?= e($error) ?></div><?php endif; ?>
  <form method="post" action="/portal/setup" class="p-form">
    <?= csrf_field() ?>
    <label class="p-field"><span>Setup key</span><input type="password" name="setup_key" required autocomplete="off"><small>The setup_key value from tshusumetso_app/config.php.</small></label>
    <label class="p-field"><span>Full name</span><input name="full_name" value="<?= e($old['full_name']) ?>" autocomplete="name" required></label>
    <label class="p-field"><span>Email</span><input type="email" name="email" value="<?= e($old['email'] ?: COMPANY['email']) ?>" autocomplete="username" required></label>
    <label class="p-field"><span>Password</span><input type="password" name="password" autocomplete="new-password" required minlength="10"><small>At least 10 characters.</small></label>
    <button class="p-btn p-btn-block" type="submit">Create the administrator</button>
  </form>
</div>
