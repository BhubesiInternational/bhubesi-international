<div class="p-card p-auth-card">
  <h1 class="p-h1"><?= e($title) ?></h1>
  <p><?= e($text) ?></p>
  <?php if (!empty($link)): ?><p><a class="p-btn" href="<?= e($link[0]) ?>"><?= e($link[1]) ?></a></p><?php endif; ?>
  <p class="p-auth-links"><a href="/portal/login">Sign in</a></p>
</div>
