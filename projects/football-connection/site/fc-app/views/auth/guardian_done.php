<?php $lede = ''; require __DIR__ . '/_hero.php'; ?>
<section class="sect"><div class="wrap narrow"><p class="prose"><?= $ok ? h($u['name']) . '’s account is now active. You can ask us to change or delete their information at any time: ' . h(PRIVACY_EMAIL) . '.' : 'The account stays switched off. Contact ' . h(PRIVACY_EMAIL) . ' if you would like it deleted.' ?></p></div></section>
