<?php $error = $error ?? null; $f = $f ?? []; ?>
<section class="page-hero facet"><div class="wrap">
  <p class="crumbs"><a href="/legends">Legends</a> / <?= h($l['display_name']) ?></p>
  <div class="legend-hero">
    <div class="ph"><?php if ($l['avatar'] && media_exists($l['avatar'])): ?><img src="<?= h(media_url($l['avatar'])) ?>" alt="<?= h($l['display_name']) ?>"><?php else: ?><?= h(initials($l['display_name'])) ?><?php endif; ?></div>
    <div><h1><?= h($l['display_name']) ?></h1><?php if ($l['nickname']): ?><p class="lede">“<?= h($l['nickname']) ?>”</p><?php endif; ?>
      <p class="lede"><?= h(implode(' · ', array_filter([$l['position'], $l['years_active'], $l['club']]))) ?></p></div>
  </div>
</div></section>
<section class="sect"><div class="wrap">
<?php if (!$public): ?><div class="pflash info">Not public. This is a draft that only the editorial team can see. It goes live once it is published and the legend or family approval is recorded.</div><?php endif; ?>
<div class="split2">
  <div>
    <?php if ($l['bio']): ?><div class="prose"><p><?= nl2br(h($l['bio'])) ?></p></div><?php endif; ?>
    <?php if ($l['honours']): ?><h2 class="u-mt36">Honours</h2><div class="prose"><p><?= nl2br(h($l['honours'])) ?></p></div><?php endif; ?>
    <p class="consent-note u-mt36">This profile is managed by Football Connection on behalf of <?= h(first_name($l['display_name'])) ?><?= $public ? ', and was approved by ' . h(preg_replace('/\s*·.*$/', '', $l['approved_by_subject'])) : '' ?>. <button type="button" class="linkbtn" data-form="legend-correction" data-prefill="legend=<?= h($l['display_name']) ?>">Suggest a correction</button>.</p>
  </div>
  <aside class="aside">
    <form method="post" action="/legends/<?= h($l['slug']) ?>" class="box pform wide" id="enquire" data-ajax><?= csrf_field() ?><?= hp_field() ?>
      <h3>Appearances and enquiries</h3>
      <p class="muted">Your enquiry goes to the Football Connection legends desk, who speak to <?= h(first_name($l['display_name'])) ?> or the family. We never share a legend’s contact details.</p>
      <?= err_box($error) ?>
      <label>Your name<input name="name" required maxlength="120" value="<?= h($f['name'] ?? ($me['name'] ?? '')) ?>"></label>
      <label>Email<input type="email" name="email" required value="<?= h($f['email'] ?? ($me['email'] ?? '')) ?>"></label>
      <label>Branch or organisation <small>Optional</small><input name="organisation" maxlength="120" value="<?= h($f['organisation'] ?? '') ?>"></label>
      <label>What is it about?<select name="purpose"><?php foreach (['Appearance at an event', 'Branch or community programme', 'Media or interview', 'Academy or youth development', 'Something else'] as $o): ?><option<?= sel($o, $f['topic'] ?? '') ?>><?= h($o) ?></option><?php endforeach; ?></select></label>
      <label>Proposed date <small>Optional</small><input name="event_date" maxlength="20" value="<?= h($f['event_date'] ?? '') ?>"></label>
      <label>Message<textarea name="message" required rows="4" maxlength="3000"><?= h($f['message'] ?? '') ?></textarea></label>
      <label class="check"><input type="checkbox" name="consent" value="1" required> <span>I agree that Football Connection may keep my details to handle this enquiry. See the <a href="/privacy">privacy notice</a>.</span></label>
      <button class="btn" type="submit">Send enquiry</button><p class="msg" hidden role="status"></p>
    </form>
  </aside>
</div>
<?php if (!empty($pins)): ?><div class="u-mt36"><p class="eyebrow">From our Facebook page</p><h2>In the news</h2><?php partial('pins', ['pins' => $pins]); ?></div><?php endif; ?>
</div></section>
