<?php /* Ported from v5 contact.html. */ ?>
<section class="page-hero"><div class="wrap">
  <p class="crumbs"><a href="/">Home</a> / Contact</p>
  <h1>Get in <span>touch</span></h1>
  <p class="lede">Questions, partnerships, media requests or a community that should be on the network. Send us a message.</p>
</div></section>
<section>
  <div class="wrap contact-grid">
    <div class="info">
      <div><small>Email</small><code id="mail">info@footballconnection.org</code><div><button class="btn ghost u-pad-sm" data-copy="#mail">Copy</button></div></div>
      <div><small>Facebook</small><a class="social-link u-chalk" href="https://www.facebook.com/profile.php?id=61596085895098" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M13.5 22v-8h2.7l.4-3.2h-3.1V8.8c0-.9.3-1.6 1.6-1.6h1.7V4.3c-.3 0-1.3-.1-2.5-.1-2.5 0-4.1 1.5-4.1 4.2v2.4H7.4V14h2.8v8h3.3z"/></svg> Football Connection</a></div>
      <div><small>Based in</small><span>Soweto, Johannesburg, South Africa</span></div>
    </div>
    <form class="form" action="/contact" method="post" data-ajax>
      <?= csrf_field() ?><?= hp_field() ?><input type="hidden" name="page" value="/contact">
      <?= err_box($error ?? null) ?>
      <div class="row2"><label>Full name <input id="c-name" name="name" required autocomplete="name" value="<?= h($f['name'] ?? ($user['name'] ?? '')) ?>"></label><label>Email <input id="c-email" name="email" type="email" required autocomplete="email" value="<?= h($f['email'] ?? ($user['email'] ?? '')) ?>"></label></div>
      <label>Topic <select id="c-topic" name="topic"><?php foreach (CONTACT_TOPICS as $k => $label): ?><option value="<?= h($k) ?>"<?= sel($k, $f['topic'] ?? getq('topic')) ?>><?= h($label) ?></option><?php endforeach; ?></select></label>
      <label>Message <textarea id="c-msg" name="message" required maxlength="4000"><?= h($f['message'] ?? '') ?></textarea></label>
      <label class="check"><input id="contact-consent" type="checkbox" name="consent" value="1" required><span>I agree that Football Connection may keep my details to reply to my message. See the <a href="/privacy">privacy notice</a>.</span></label>
      <button class="btn" type="submit">Send message</button>
      <p class="msg" hidden role="status"></p>
    </form>
  </div>
</section>
