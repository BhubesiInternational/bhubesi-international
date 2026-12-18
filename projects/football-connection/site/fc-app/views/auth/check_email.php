<?php require __DIR__ . '/_hero.php'; ?>
<section class="sect"><div class="wrap narrow">
  <p class="prose">We sent a confirmation link<?= $e ? ' to <b>' . h($e) . '</b>' : '' ?>. Open it to activate your account. It works for 48 hours. Check your spam or promotions folder if it is not in your inbox.</p>
  <?php if ($e): ?><form method="post" action="/check-email" class="pactions u-mt14"><?= csrf_field() ?><button class="btn ghost">Send the link again</button><a href="/join">Use a different email</a></form><?php endif; ?>
</div></section>
