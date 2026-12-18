<?php require __DIR__ . '/_hero.php'; ?>
<section class="sect"><div class="wrap narrow">
<?php if ($done): ?>
  <div class="pflash ok">If that email belongs to an account, a reset link is on its way. It expires in 60 minutes.</div><a class="btn ghost" href="/sign-in">Back to sign in</a>
<?php else: ?>
  <form method="post" action="/forgot-password" class="pform"><?= csrf_field() ?><label>Your email<input type="email" name="email" required autocomplete="username"></label><div class="pactions"><button class="btn">Email me a reset link</button></div></form>
<?php endif; ?>
</div></section>
