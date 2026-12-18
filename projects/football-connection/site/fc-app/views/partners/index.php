<?php /* Partners: the boardroom. Combined figures only; packages are discussed, never published (decision Q17). */ ?>
<section class="page-hero facet"><div class="wrap">
  <p class="crumbs"><a href="/">Home</a> / Partners</p>
  <h1>Partner with <span>the network</span></h1>
  <p class="lede">Partnerships expand distribution, trust and what the platform can do for supporters. Every partnership is formal and written.</p>
  <div class="cta-row"><a class="btn" href="#enquire">Start the conversation</a><a class="btn ghost" href="#impact">See the reach</a></div>
</div></section>
<section>
  <div class="wrap">
    <div class="head"><p class="eyebrow">Partnership architecture</p><h2>Five ways to partner</h2></div>
    <div class="offer three">
      <div><h3>Clubs and supporter structures</h3><ul><li>Permissioned community onboarding</li><li>Brand and IP permissions</li><li>Ticketing and official-channel integrations</li></ul></div>
      <div><h3>Financial and payment partners</h3><ul><li>Payment services for a later release</li><li>Financial literacy and member benefits</li><li>Sponsorship opportunities</li></ul></div>
      <div><h3>Legends, academies and NPOs</h3><ul><li>Verified profiles and appearance requests</li><li>Events and programmes</li><li>Mentorship and legend-to-player programmes</li></ul></div>
      <div><h3>Commercial sponsors</h3><ul><li>Member benefits and rewards</li><li>Campaigns and category sponsorship</li><li>Measurable, consent-based engagement</li></ul></div>
      <div><h3>Ticketing and technology</h3><ul><li>API or referral integrations</li><li>Identity verification and CRM</li><li>Analytics and customer support</li></ul></div>
      <div class="u-night"><h3 class="u-light">Anchor communities</h3><p class="u-mute-l">Branches, businesses and legends who join early help shape what we build next.</p><a class="btn u-js" href="/join">Join free</a></div>
    </div>
    <p class="feed-note">Working with an institution is a partnership, not a claim of endorsement, accreditation or funding. We never present Football Connection as official to any club, league or federation without written agreement.</p>
  </div>
</section>
<section class="sect alt" id="impact"><div class="wrap">
  <div class="sect-h"><div><p class="eyebrow">Live on the platform</p><h2>The reach, today</h2><p>Combined figures, updated live. Partners never see individual members’ details, and small numbers are not shown exactly.</p></div></div>
  <div class="figs">
    <div class="fig"><b><?= h(safe_count($figures['members'])) ?></b><span>Active members</span></div>
    <div class="fig"><b><?= h(safe_count($figures['branches'])) ?></b><span>Verified branches</span></div>
    <div class="fig"><b><?= h(safe_count($figures['businesses'])) ?></b><span>Supporter businesses</span></div>
    <div class="fig"><b><?= h(safe_count($figures['listings'])) ?></b><span>Marketplace listings</span></div>
    <div class="fig"><b><?= h(safe_count($figures['youth'])) ?></b><span>Members aged 35 or younger</span></div>
  </div>
  <p class="muted u-mt14">Approved partners get a private partner view with more combined figures, under My space. Sponsorship and programme packages are tailored to each partner and shared in conversation, not published.</p>
</div></section>
<section class="people">
  <div class="wrap">
    <div class="head"><p class="eyebrow">Proof of concept</p><h2>Supporters will build together</h2></div>
    <div class="split">
      <div class="prose"><p>Before the platform existed, supporters of three rival clubs worked together to bring a Nigerian fan to the Soweto Derby, with support from DIRCO and local businesses. <a class="u-flare" href="/initiatives/anoda-mirakle">Read about Initiative 1.</a></p></div>
      <figure class="figure"><img src="/assets/img/team-salute.jpg" alt="The campaign team in Soweto" loading="lazy"></figure>
    </div>
  </div>
</section>
<section class="people" id="network"><div class="wrap">
  <div class="head"><p class="eyebrow">Our network</p><h2>Partnership should benefit supporters</h2><p class="lede">Football Connection complements clubs and institutions. It does not replace official club communications, fixtures, memberships or administration. We describe every relationship accurately, and imply no endorsement, logo permission or approval without evidence.</p></div>
  <div class="gives"><div><small class="gk">Supporters structure</small><h3>Orlando Pirates FC Gauteng Provincial Supporters Structure</h3><p>Our partner for the 2026 programme and Legends Unite, working with its Welfare Committee and branches across Gauteng.</p></div><div><small class="gk">Government programme</small><h3>Gauteng Department of Sport, Arts, Culture and Recreation</h3><p>A partner for heritage and recreation activities with supporters.</p></div><div><small class="gk">Support pathway</small><h3>Gauteng Department of Social Development</h3><p>Working with us so that food parcels reach supporters and legends who need them.</p></div><div><small class="gk">Programme partner</small><h3>Al-Tawheed</h3><p>A partner of the 2026 programme and Legends Unite in Diepkloof.</p></div><div><small class="gk">Club relationship</small><h3>Orlando Pirates Football Club</h3><p>A respectful working relationship between the club and its supporters. No official endorsement is implied.</p></div><div><small class="gk">Wider network</small><h3>Supporters, legends, NGOs and businesses</h3><p>The wider network for social cohesion, heritage, recreation, economic opportunity and community coordination.</p></div></div>
</div></section>
<section id="enquire">
  <div class="wrap contact-grid">
    <div class="prose"><p class="eyebrow">Enquire</p><h2>Start the conversation</h2><p>Tell us who you are and what you have in mind. We'll reply by email.</p></div>
    <form class="form" action="/partners" method="post" data-ajax>
      <?= csrf_field() ?><?= hp_field() ?><input type="hidden" name="page" value="/partners">
      <?= err_box($error ?? null) ?>
      <div class="row2"><label>Full name <input id="p-name" name="name" required autocomplete="name" value="<?= h($f['name'] ?? ($user['name'] ?? '')) ?>"></label><label>Email <input id="p-email" name="email" type="email" required autocomplete="email" value="<?= h($f['email'] ?? ($user['email'] ?? '')) ?>"></label></div>
      <div class="row2"><label>Organisation <input id="p-org" name="organisation" autocomplete="organization" required value="<?= h($f['organisation'] ?? '') ?>"></label><label>Phone (optional) <input id="p-phone" name="phone" type="tel" autocomplete="tel" value="<?= h($f['phone'] ?? '') ?>"></label></div>
      <label>Partnership type <select id="p-topic" name="topic"><?php foreach (PARTNER_TYPES as $t): ?><option<?= sel($t, $f['topic'] ?? '') ?>><?= h($t) ?></option><?php endforeach; ?></select></label>
      <label>Message <textarea id="p-msg" name="message" required maxlength="4000"><?= h($f['message'] ?? '') ?></textarea></label>
      <label class="check"><input id="partner-consent" type="checkbox" name="consent" value="1" required><span>I agree that Football Connection may keep my details to reply to this enquiry. See the <a href="/privacy">privacy notice</a>.</span></label>
      <button class="btn" type="submit">Send enquiry</button>
      <p class="msg" hidden role="status"></p>
    </form>
  </div>
</section>
