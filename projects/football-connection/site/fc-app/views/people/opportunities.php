<section class="page-hero"><div class="wrap"><p class="crumbs"><a href="/supporters">Supporters</a> / Opportunities</p><h1>Open <span>opportunities</span></h1><p class="lede">Trials, jobs, sponsorships, events and volunteering, posted by verified businesses and partners.</p></div></section>
<section class="sect"><div class="wrap">
  <div class="chips"><a class="chipf" href="/opportunities"<?= $cat === '' ? ' aria-current="page"' : '' ?>>All</a><?php foreach (OPP_CATS as $k => $label): ?><a class="chipf" href="/opportunities?cat=<?= h($k) ?>"<?= $cat === $k ? ' aria-current="page"' : '' ?>><?= h($label) ?></a><?php endforeach; ?></div>
  <?php if (!$rows): ?><div class="empty-box u-mt14">No open opportunities right now. Check back soon, or <button type="button" class="linkbtn" data-form="opportunity-submit">share one with us</button>.</div><?php endif; ?>
  <div class="dir-grid u-mt14"><?php foreach ($rows as $o): $href = profile_url($o); ?>
    <article class="dcard" id="o<?= (int)$o['id'] ?>"><span class="tag"><?= h(OPP_CATS[$o['category']] ?? $o['category']) ?></span><h3><?= h($o['title']) ?></h3><p><a href="<?= h($href) ?>"><?= h($o['display_name']) ?></a><?= $o['location'] ? ' · ' . h($o['location']) : '' ?></p><p><?= nl2br(h(excerpt($o['description'], 400))) ?></p><?php if ($o['deadline']): ?><p class="muted">Closes <?= h(fdate($o['deadline'])) ?></p><?php endif; ?><a class="btn small" href="<?= h($href) ?>#contact">How to apply</a></article>
  <?php endforeach; ?></div>
</div></section>
