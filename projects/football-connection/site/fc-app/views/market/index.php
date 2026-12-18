<?php /* Marketplace: the street market. Live listings first, then the story. */ ?>
<section class="phero facet"><div class="wrap">
  <div><p class="crumbs"><a href="/">Home</a> / Marketplace</p>
  <p class="eyebrow u-red-l">Supporter marketplace</p><h1>Buy from <span>your own.</span></h1><p class="lede">We have seen supporters build businesses: catering, printing, transport, clothing, events. Now we want to connect your business to the buyers and partners who can help it grow.</p>
  <div class="cta cta-row"><a class="btn" href="#listings">Browse the marketplace</a><a class="btn ghost btn-outline-w2" href="<?= $user ? '/my/roles#role-business' : '/join?role=business' ?>">List your business free</a></div></div>
  <img class="u-obj30" src="/assets/img/supporter-enterprise.jpg" alt="Two Orlando Pirates supporters at the stadium, one in a feathered Pirates headdress">
</div></section>
<section class="sect" id="listings"><div class="wrap">
  <div class="sect-h"><div><h2>On the market</h2><p>Request a quote and the business replies to you directly. Prices and payment are agreed between you and the business; nothing is paid on the platform.</p></div></div>
  <form class="filters" method="get" action="/marketplace#listings"><input name="q" type="search" placeholder="Search services, businesses or areas" value="<?= h($qs) ?>" aria-label="Search"><select name="cat" aria-label="Category"><option value="">All categories</option><?php foreach (LISTING_CATS as $c): ?><option<?= sel($c, $cat) ?>><?= h($c) ?></option><?php endforeach; ?></select><button class="btn">Search</button><?php if ($qs !== '' || $cat !== ''): ?><a class="btn ghost" href="/marketplace#listings">Clear</a><?php endif; ?></form>
  <?php if (!$rows): ?><div class="empty-box">No listings match yet. <a href="<?= $user ? '/my/roles#role-business' : '/join?role=business' ?>">List your business</a> and be the first.</div><?php endif; ?>
  <div class="dir-grid">
  <?php foreach ($rows as $l): ?>
    <article class="lcard">
      <a class="ph" href="/marketplace/<?= h($l['slug']) ?>#l<?= (int)$l['id'] ?>"><?php if ($l['photo'] && media_exists($l['photo'])): ?><img src="<?= h(media_url($l['photo'])) ?>" alt="" loading="lazy"><?php else: ?><span><?= h($l['category']) ?></span><?php endif; ?></a>
      <div class="bd">
        <span class="tag"><?= h($l['category']) ?></span>
        <h3><?= h($l['title']) ?></h3>
        <p class="by"><a href="/marketplace/<?= h($l['slug']) ?>"><?= h($l['display_name']) ?></a><?= $l['verified'] ? ' <span class="verified">Verified</span>' : '' ?><?= $l['area'] ? ' · ' . h($l['area']) : '' ?></p>
        <?php if ($l['price_text']): ?><p class="price"><?= h($l['price_text']) ?></p><?php endif; ?>
        <a class="btn small" href="/marketplace/<?= h($l['slug']) ?>#l<?= (int)$l['id'] ?>">Request a quote</a>
      </div>
    </article>
  <?php endforeach; ?>
  </div>
  <?php if ($biz): ?><div class="sect-h u-mt36"><h2>Supporter businesses</h2></div>
  <div class="dir-grid"><?php foreach ($biz as $b): ?><a class="dcard" href="/marketplace/<?= h($b['slug']) ?>"><div class="dhead"><?= avatar_html($b, 'pav') ?><div><h3><?= h($b['display_name']) ?></h3><p><?= h($b['city']) ?></p></div></div><p><?= h(excerpt($b['headline'] ?: $b['bio'], 120)) ?></p><div class="tagrow"><?= $b['verified'] ? '<span class="verified">Verified</span>' : '' ?><span class="tag"><?= (int)$b['n'] ?> listing<?= (int)$b['n'] === 1 ? '' : 's' ?></span></div><span class="go">Visit storefront →</span></a><?php endforeach; ?></div><?php endif; ?>
</div></section>
<section><div class="wrap">
  <div class="head"><p class="eyebrow">What we do for you</p><h2>How the platform serves businesses</h2></div>
  <div class="gives"><div><h3>Get listed</h3><p>A free storefront with up to 30 listings. Registered businesses earn a Verified badge after our BizPortal check.</p></div><div><h3>Find buyers</h3><p>The Supporter Business Exchange matches qualifying businesses to real buyer demand from corporates, events and institutions.</p></div><div><h3>Get ready</h3><p>Referrals to development partners for compliance, skills and capacity.</p></div><div><h3>Quote requests</h3><p>Members request quotes from your listings; you reply directly by email or WhatsApp. No fees and no payments on the platform.</p></div><div><h3>Grow</h3><p>Every sale, job and contract is measured, so your growth is visible to partners.</p></div><div><h3>Sectors</h3><p>Catering, clothing, printing and branding, cleaning, transport, fresh produce, media, technology, accommodation and events.</p></div></div>
  <p class="eyebrow u-mt36">The other pillars</p><div class="otherp"><a href="/supporters">Supporters</a><a href="/branches">Branches</a><a href="/legends">Legends</a><a href="/partners">Partners</a></div>
</div></section>
<section class="people" id="opportunities"><div class="wrap">
  <div class="head"><p class="eyebrow">Opportunities</p><h2>Supporters should benefit from the value they create together</h2><p class="lede">Connecting supporter businesses, suppliers, skills, jobs, sponsorship and collective saving across branches.</p></div>
  <div class="progs"><article class="prog"><small class="gk">Business directory</small><h3>Supporter-owned businesses</h3><p>Verified business profiles with products, services, location and branch.</p><a class="btn ghost sm" href="<?= $user ? '/my/roles#role-business' : '/join?role=business' ?>">List your business</a></article><article class="prog"><small class="gk">Skills and employment</small><h3>Opportunities board</h3><p>Jobs, training, mentorship and pathways shared by trusted partners.</p><button type="button" class="btn ghost sm" data-form="opportunity-submit">Share an opportunity</button></article><article class="prog"><small class="gk">Collective saving</small><h3>Stokvel network</h3><p>Supporter-led interest groups, information sessions and financial discipline.</p><button type="button" class="btn ghost sm" data-form="stokvel">Register interest</button></article><article class="prog"><small class="gk">Partnerships</small><h3>Sponsorship and procurement</h3><p>Connecting sponsors and suppliers with supporter businesses and community initiatives, transparently.</p><button type="button" class="btn ghost sm" data-form="partner-submit">Start a conversation</button></article><article class="prog"><small class="gk">Entrepreneurship</small><h3>Business development</h3><p>Peer support, market access, mentorship and referrals through the supporter network.</p><button type="button" class="btn ghost sm" data-form="business-submit">Register interest</button></article><article class="prog"><small class="gk">Community value</small><h3>Local economic participation</h3><p>Ways for branches to identify local needs and connect them with local services.</p><button type="button" class="btn ghost sm" data-form="opportunity-submit">Share a need</button></article></div>
  <p class="fineprint">We list businesses and opportunities only once they have been verified. No financial product is offered on this site, and Football Connection never holds supporters’ money.</p>
</div></section>
<section class="join-band" id="join"><div class="wrap">
  <div><h2>Be part of the platform from the start</h2><p>Accounts are open and free. Join now, and help shape what we build next together.</p></div>
  <div class="join-actions u-grid12"><a class="btn btn-white" href="/join">Join free</a><a class="btn ghost btn-outline-w" href="/partners#enquire">Partner with us</a></div>
</div></section>
