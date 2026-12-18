<?php $f = $f ?? []; $v = fn(string $k) => h((string)($f[$k] ?? '')); ?>
<section class="page-hero facet"><div class="wrap">
  <p class="crumbs"><a href="/memorial">Memorial</a> / <?= h(MEMORIAL_KINDS[$m['kind']] ?? '') ?></p>
  <h1 class="mem-name"><?= h($m['name']) ?></h1>
  <?php if ($dates): ?><p class="mem-dates"><?= h($dates) ?></p><?php endif; ?>
</div></section>
<section class="sect"><div class="wrap">
<div class="split2">
  <div>
    <?php if ($m['photo'] && media_exists($m['photo'])): ?><img class="mem-photo" src="<?= h(media_url($m['photo'])) ?>" alt="<?= h($m['name']) ?>"><?php endif; ?>
    <div class="tribute u-mt14"><p><?= nl2br(h($m['tribute'])) ?></p></div>
    <?php if ($m['club'] || $m['branch']): ?><p class="muted u-mt14"><?= h(implode(' · ', array_filter([$m['club'], $m['branch']]))) ?></p><?php endif; ?>
    <hr class="gold-rule">
    <?php if ($msgs): ?>
      <h2>Messages</h2>
      <div class="msgs u-mt14"><?php foreach ($msgs as $x): ?><div class="msg"><b><?= h($x['name']) ?></b><p><?= nl2br(h($x['message'])) ?></p><time class="muted"><?= h(when($x['created'], false)) ?></time></div><?php endforeach; ?></div>
    <?php else: ?><p class="muted">No messages yet. You are welcome to leave the first.</p><?php endif; ?>
  </div>
  <aside class="aside" id="candles">
    <div class="box">
      <p class="candles"><svg class="flame" viewBox="0 0 24 24" aria-hidden="true" width="26" height="26" fill="#C9A14A"><path d="M12 2c1.5 2.5 3 4 3 6a3 3 0 0 1-6 0c0-2 1.5-3.5 3-6zM10 12h4v10h-4z"/></svg><span class="candle-count"><?= (int)$candles ?></span><span class="muted"><?= $candles === 1 ? 'candle lit' : 'candles lit' ?></span></p>
      <?= $tab !== 'family' ? err_box($error ?? null) : '' ?>
      <form method="post" action="/memorial/<?= h($m['slug']) ?>" class="pform wide u-mt14"><?= csrf_field() ?><?= hp_field() ?><input type="hidden" name="act" value="candle">
        <?php if (!$user): ?><label>Your name<input name="name" maxlength="80" required value="<?= $v('name') ?>"></label><?php endif; ?>
        <label>A message <small>Optional. A moderator reads every message before it appears.<?= $user ? ' A candle without words shows straight away.' : '' ?></small><textarea name="message" rows="3" maxlength="600"><?= $tab === 'candle' ? $v('message') : '' ?></textarea></label>
        <button class="btn" type="submit">Light a candle</button>
      </form>
    </div>
  </aside>
</div>
<details class="u-mt36"<?= $tab === 'family' ? ' open' : '' ?>><summary>Are you family? Ask us to change, hide or remove this tribute</summary>
  <?= $tab === 'family' ? err_box($error ?? null) : '' ?>
  <form method="post" action="/memorial/<?= h($m['slug']) ?>" class="form u-mt14 wrap narrow"><?= csrf_field() ?><?= hp_field() ?><input type="hidden" name="act" value="family">
    <?php if (!$user): ?><div class="row2"><label>Your name<input name="name" maxlength="120" required value="<?= $v('name') ?>"></label><label>Your email<input type="email" name="email" required value="<?= $v('email') ?>"></label></div><?php endif; ?>
    <div class="row2"><label>Your relationship<input name="relationship" maxlength="120" value="<?= $v('relationship') ?>"></label>
      <label>What would you like?<select name="want"><option value="change">Change the tribute</option><option value="hide"<?= sel('hide', $f['want'] ?? '') ?>>Hide it for now</option><option value="remove"<?= sel('remove', $f['want'] ?? '') ?>>Remove it</option></select></label></div>
    <label>Tell us more<textarea name="message" rows="3" maxlength="2000" required><?= $tab === 'family' ? $v('message') : '' ?></textarea></label>
    <button class="btn ghost" type="submit">Send to the committee</button>
  </form>
</details>
</div></section>
