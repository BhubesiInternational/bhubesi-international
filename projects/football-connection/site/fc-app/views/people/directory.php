<section class="page-hero"><div class="wrap"><p class="crumbs"><a href="/">Home</a> / Directory</p><h1>The football <span>family</span></h1><p class="lede">Supporters, businesses and partners who have chosen to be seen. Contact details stay private: messages go through the platform. Legends have <a href="/legends">their own page</a>.</p></div></section>
<section class="sect"><div class="wrap">
  <div class="chips"><?php foreach ($types as $k => $l): ?><a class="chipf" href="/directory?t=<?= h($k) ?>"<?= $type === $k ? ' aria-current="page"' : '' ?>><?= h($l) ?></a><?php endforeach; ?></div>
  <form class="filters u-mt14" method="get" action="/directory"><input type="hidden" name="t" value="<?= h($type) ?>"><input name="q" type="search" placeholder="Search by name or area" value="<?= h($qs) ?>" aria-label="Search"><button class="btn ghost">Search</button></form>
  <?php if (!$rows): ?><div class="empty-box">Nobody matches yet. <a href="/my/profile">Create your profile</a> and be seen.</div><?php endif; ?>
  <div class="dir-grid"><?php foreach ($rows as $pr): ?>
    <a class="dcard" href="<?= h(profile_url($pr)) ?>"><div class="dhead"><?= avatar_html($pr) ?><div><span class="tag"><?= h(PROFILE_TYPES[$pr['type']]) ?></span><h3><?= h($pr['display_name']) ?></h3></div></div><p><?= h($pr['headline'] ?: $pr['city']) ?></p><?php if ($pr['verified']): ?><div class="tagrow"><span class="verified">Verified</span></div><?php endif; ?></a>
  <?php endforeach; ?></div>
</div></section>
