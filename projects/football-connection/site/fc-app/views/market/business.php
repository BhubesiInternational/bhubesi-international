<section class="page-hero facet"><div class="wrap">
  <p class="crumbs"><a href="/marketplace">Marketplace</a> / <?= h($b['display_name']) ?></p>
  <div class="store-head"><?= avatar_html($b, 'pav') ?><div><h1><?= h($b['display_name']) ?></h1><p class="lede"><?= h($b['headline']) ?></p><?php if ($b['verified']): ?><span class="verified">Verified business</span><?php endif; ?></div></div>
</div></section>
<section class="sect"><div class="wrap">
<?php if ($b['status'] !== 'published'): ?><div class="pflash info">Not public. Only you and our team can see this storefront.</div><?php endif; ?>
<?= err_box($err) ?>
<div class="split2">
  <div>
    <div class="sect-h"><h2>Services</h2><span class="muted"><?= count($listings) ?> listed</span></div>
    <?php if (!$listings): ?><div class="empty-box">No services listed yet.</div><?php endif; ?>
    <div class="u-grid24">
    <?php foreach ($listings as $l): ?>
      <article class="box" id="l<?= (int)$l['id'] ?>">
        <?php if ($l['photo'] && media_exists($l['photo'])): ?><img class="listing-ph" src="<?= h(media_url($l['photo'])) ?>" alt="" loading="lazy"><?php endif; ?>
        <div class="tagrow"><span class="tag"><?= h($l['category']) ?></span><?php if ($l['area']): ?><span class="tag"><?= h($l['area']) ?></span><?php endif; ?></div>
        <h3><?= h($l['title']) ?></h3>
        <?php if ($l['description']): ?><p><?= nl2br(h($l['description'])) ?></p><?php endif; ?>
        <?php if ($l['price_text']): ?><p class="price"><?= h($l['price_text']) ?></p><?php endif; ?>
        <?php if ($owner): ?><a class="btn small ghost" href="/my/business?edit=<?= (int)$l['id'] ?>">Edit listing</a>
        <?php elseif ($me && $me['status'] === 'active' && !$me['is_minor']): ?>
          <details><summary class="btn small">Request a quote</summary>
          <form method="post" action="/marketplace/quote" class="pform wide u-mt14"><?= csrf_field() ?><input type="hidden" name="lid" value="<?= (int)$l['id'] ?>">
            <label>What do you need?<textarea name="message" rows="3" maxlength="1500" required placeholder="Date, quantity, area"></textarea></label>
            <?php if ($me['whatsapp'] || $me['phone']): ?><label class="check"><input type="checkbox" name="share_wa" value="1"> <span>They may also contact me on WhatsApp</span></label><?php endif; ?>
            <p class="muted">The business sees your name and email so they can reply. You agree the price and payment directly with them.</p>
            <button class="btn small">Send request</button></form></details>
        <?php elseif (!$me): ?><a class="btn small ghost" href="/sign-in">Sign in to request a quote</a><?php endif; ?>
      </article>
    <?php endforeach; ?>
    </div>
    <?php if ($opps): ?><div class="sect-h u-mt36"><h2>Open opportunities</h2></div><div class="dir-grid"><?php foreach ($opps as $o): ?><div class="dcard"><span class="tag"><?= h(OPP_CATS[$o['category']] ?? '') ?></span><h3><?= h($o['title']) ?></h3><p><?= nl2br(h($o['description'])) ?></p></div><?php endforeach; ?></div><?php endif; ?>
  </div>
  <aside class="aside">
    <div class="box">
      <?php if ($b['bio']): ?><p><?= nl2br(h($b['bio'])) ?></p><?php endif; ?>
      <dl class="kv"><?php if ($b['city']): ?><dt>Area</dt><dd><?= h($b['city']) ?></dd><?php endif; ?><?php if ($b['website']): ?><dt>Website</dt><dd><a href="<?= h($b['website']) ?>" target="_blank" rel="noopener nofollow"><?= h(preg_replace('#^https://#', '', $b['website'])) ?></a></dd><?php endif; ?></dl>
      <?php if ($b['whatsapp_public']): ?><a class="btn ghost" href="<?= h(wa_link($b['whatsapp_public'], 'Sawubona, I found you on the Football Connection marketplace')) ?>" target="_blank" rel="noopener">Message on WhatsApp</a><?php endif; ?>
    </div>
    <?php if ($me && $me['status'] === 'active' && !$me['is_minor'] && !$owner): ?>
    <form method="post" action="/marketplace/<?= h($b['slug']) ?>" class="box pform wide"><?= csrf_field() ?><h3>Send a message</h3><label>Message<textarea name="message" rows="4" maxlength="1500" required></textarea></label><p class="muted">Sent by email. They reply to your email address.</p><button class="btn ghost">Send message</button></form>
    <?php endif; ?>
    <p class="consent-note">Football Connection lists supporter businesses but is not party to any agreement or payment between you and the business.</p>
  </aside>
</div>
</div></section>
