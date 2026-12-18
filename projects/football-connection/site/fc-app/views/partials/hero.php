<section class="page-hero<?= !empty($dark) ? ' dark' : '' ?>"><div class="wrap">
  <?php if (!empty($crumbs)): ?><p class="crumbs"><?= $crumbs ?></p><?php endif; ?>
  <h1><?= $h1 ?></h1>
  <?php if (!empty($lede)): ?><p class="lede"><?= $lede ?></p><?php endif; ?>
  <?php if (!empty($actions)): ?><div class="cta-row"><?= $actions ?></div><?php endif; ?>
</div></section>
