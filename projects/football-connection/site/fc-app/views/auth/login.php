<?php require __DIR__ . '/_hero.php'; ?>
<section class="sect"><div class="wrap narrow">
  <?= err_box($err) ?>
  <?php if ($err && str_starts_with($err, 'Please confirm')): ?><p><a class="btn small ghost" href="/check-email">Send the link again</a></p><?php endif; ?>
  <form method="post" action="/sign-in" class="pform">
    <?= csrf_field() ?>
    <label>Email<input type="email" name="email" required autocomplete="username" value="<?= h($email) ?>"></label>
    <label>Password<input type="password" name="pw" required autocomplete="current-password"></label>
    <div class="pactions"><button class="btn">Sign in</button><a href="/forgot-password">Forgot your password?</a></div>
    <p class="muted">New here? <a href="/join">Join free</a>.</p>
  </form>
</div></section>
