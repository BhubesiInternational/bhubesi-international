<section class="page-hero"><div class="wrap">
  <p class="crumbs"><a href="/">Home</a> / Updates</p>
  <h1>What’s <span>happening</span></h1>
  <p class="lede">News, photos and videos from Football Connection, straight from our Facebook page as we post them.</p>
</div></section>
<section class="sect"><div class="wrap">
  <?php if ($pins): ?><div class="sect-h"><div><p class="eyebrow">Pinned by the team</p><h2>Don’t miss</h2></div></div><?php partial('pins', ['pins' => $pins]); ?><?php endif; ?>
  <div class="updates-grid u-mt36">
    <div><div class="sect-h"><div><p class="eyebrow">Live from Facebook</p><h2>Latest posts</h2></div></div><?php partial('fb_page', ['height' => 900]); ?></div>
    <aside class="aside">
      <div class="box"><h3>Never miss an update</h3><p class="muted">Follow the page on Facebook, or join free and your branch notices and opportunities come to your member space.</p>
        <a class="btn" href="<?= h(FACEBOOK_PAGE) ?>" target="_blank" rel="noopener">Follow on Facebook</a>
        <?php if (!$user): ?><a class="btn ghost" href="/join">Join free</a><?php endif; ?></div>
      <div class="box"><h3>Upcoming and recent</h3><p class="muted">Events, workshops and initiatives.</p><a class="btn ghost" href="/events">See events</a></div>
    </aside>
  </div>
</div></section>
