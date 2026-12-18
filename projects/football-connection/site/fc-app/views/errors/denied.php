<?php if (($GLOBALS['__layout'] ?? '') === 'admin'): ?><div class="card"><h2>Not part of your role</h2><p><?= h($why) ?></p><p>This area is managed by <?= h(OWNER_EMAIL) ?>. Ask the owner if you need access.</p></div><?php else: ?>
<section class="page-hero"><div class="wrap"><h1>Not <span>available</span> to you</h1><p class="lede"><?= h($why) ?></p><div class="cta-row"><a class="btn" href="<?= current_user() ? '/my' : '/sign-in' ?>"><?= current_user() ? 'Go to my space' : 'Sign in' ?></a><a class="btn ghost" href="/">Home</a></div></div></section>
<?php endif; ?>
