<?php /* Legends: the hall of fame. Only profiles the legend or family approved are shown (decision Q13). */ ?>
<section class="phero facet"><div class="wrap">
  <div><p class="crumbs"><a href="/">Home</a> / Legends</p>
  <p class="eyebrow u-red-l">For legends</p><h1>The appreciation <span>you earned.</span></h1><p class="lede">You built our clubs’ history and gave us the memories we still sing about. Many of you still give back to the game. Now it is our turn to give back to you.</p>
  <div class="cta cta-row"><a class="btn" href="#hall">Meet the legends</a><button type="button" class="btn ghost btn-outline-w2" data-form="legend-enquiry">I am a legend, or family</button></div></div>
  <img src="/assets/img/legend.jpg" alt="An Orlando Pirates legend at the legends dinner">
</div></section>
<section><div class="wrap">
  <div class="head"><p class="eyebrow">What we do for you</p><h2>How the platform serves legends</h2></div>
  <div class="gives"><div><h3>Support your work</h3><p>Partners and supporters can find and connect with the academies and businesses you already run.</p></div><div><h3>Appreciation</h3><p>Recognition for the effort you put into your clubs and the impact you had on our lives.</p></div><div><h3>Services</h3><p>Access to mental health support and financial management for life after football.</p></div><div><h3>Legend-to-player</h3><p>Share your life lessons with young players: substance abuse risks, money, family and building a career that lasts.</p></div><div><h3>Appearances</h3><p>Profiles managed with care by Football Connection, and enquiries for appearances passed on to you. Nothing is published without your approval.</p></div><div><h3>Legacy Council</h3><p>Respected former players guiding our advocacy, mentorship and storytelling.</p></div></div>
  <p class="eyebrow u-mt36">The other pillars</p><div class="otherp"><a href="/supporters">Supporters</a><a href="/branches">Branches</a><a href="/marketplace">Businesses</a><a href="/partners">Partners</a></div>
</div></section>
<section class="sect" id="hall"><div class="wrap">
  <div class="sect-h"><div><p class="eyebrow">The hall</p><h2>The people who shaped the game</h2><p>Every profile here is managed by Football Connection on the legend’s behalf, and published only after the legend or their family approved it.</p></div></div>
  <?php if (!$rows): ?>
  <div class="empty-box"><p><b>The hall is being prepared with care.</b> We are speaking with legends and their families first, and each profile goes up only once they have approved the words and the photograph.</p><p class="u-mt14"><button type="button" class="btn" data-form="legend-enquiry">Are you a legend, or family? Speak to us</button></p></div>
  <?php else: ?>
  <form class="filters" method="get" action="/legends#hall"><label class="sr" for="lq">Search the hall</label><input id="lq" name="q" type="search" placeholder="Search by name, nickname or position" value="<?= h($qs) ?>" data-filter="#hallGrid" data-count="#lgCount"><button class="btn ghost">Search</button></form>
  <p class="count-line" id="lgCount"><?= count($rows) ?> <?= count($rows) === 1 ? 'legend' : 'legends' ?></p>
  <div class="hall" id="hallGrid">
  <?php foreach ($rows as $l): ?>
    <a class="hcard" href="/legends/<?= h($l['slug']) ?>" data-search="<?= h(mb_strtolower($l['display_name'] . ' ' . $l['nickname'] . ' ' . $l['position'])) ?>">
      <span class="ph"><?php if ($l['avatar'] && media_exists($l['avatar'])): ?><img src="<?= h(media_url($l['avatar'])) ?>" alt="" loading="lazy"><?php else: ?><?= h(initials($l['display_name'])) ?><?php endif; ?></span>
      <span class="bd"><b><?= h($l['display_name']) ?></b><?php if ($l['nickname']): ?><i>“<?= h($l['nickname']) ?>”</i><?php endif; ?><small><?= h(implode(' · ', array_filter([$l['position'], $l['years_active']]))) ?></small></span>
    </a>
  <?php endforeach; ?>
  </div>
  <?php endif; ?>
  <p class="fineprint">Know a detail we should correct? <button type="button" class="linkbtn" data-form="legend-correction">Suggest a correction</button>. Legends who have passed on are honoured in the <a href="/memorial">memorial</a>.</p>
</div></section>
<section class="join-band" id="join"><div class="wrap">
  <div><h2>Be part of the platform from the start</h2><p>Accounts are open and free. Join now, and help shape what we build next together.</p></div>
  <div class="join-actions u-grid12"><a class="btn btn-white" href="/join">Join free</a><a class="btn ghost btn-outline-w" href="/partners#enquire">Partner with us</a></div>
</div></section>
