<?php /* Memorial: quiet by design. No ads, no calls to buy, no bright red. */
$f = $f ?? []; $v = fn(string $k) => h((string)($f[$k] ?? ''));
$flame = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2c1.5 2.5 3 4 3 6a3 3 0 0 1-6 0c0-2 1.5-3.5 3-6zM10 12h4v10h-4z"/></svg>'; ?>
<section class="page-hero facet"><div class="wrap">
  <p class="crumbs">Memorial</p>
  <h1>Those who walked <span>with us</span></h1>
  <p class="lede">A quiet place to remember the supporters, legends and executives we have lost. Anyone may ask us to remember someone; a committee approves each tribute with care.</p>
</div></section>

<?php if ($today): ?>
<section class="silence" aria-label="Today we remember"><div class="wrap">
  <svg class="flame" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2c1.5 2.5 3 4 3 6a3 3 0 0 1-6 0c0-2 1.5-3.5 3-6zM10 12h4v10h-4z"/></svg>
  <h2><?= $today['minute'] ? 'A minute of silence' : 'Today we remember' ?></h2>
  <p><?= h($today['text']) ?></p>
  <p><a class="btn ghost" href="<?= h($today['url']) ?>">Light a candle</a></p>
</div></section>
<?php endif; ?>

<section class="sect"><div class="wrap">
  <p class="mem-intro">Football is carried by people. Some of them gave their weekends, their voices and their lives to the game and to their branches. We remember them here, by name, so that the football family does not forget. Every tribute is approved by the memorial committee, and families can ask us to change or remove a tribute at any time.</p>
  <hr class="gold-rule">
<?php if (!$groups): ?>
  <div class="empty-box"><p>The first tributes are being prepared with the families. If there is someone you would like us to remember, you can tell us below.</p></div>
<?php endif; ?>
<?php foreach (MEMORIAL_GROUPS as $k => $title): if (empty($groups[$k])) continue; ?>
  <div class="sect-h"><div><p class="eyebrow">In memory</p><h2><?= h($title) ?></h2></div></div>
  <div class="mem-grid">
  <?php foreach ($groups[$k] as $m): ?>
    <a class="mem" href="/memorial/<?= h($m['slug']) ?>">
      <?php if ($m['photo'] && media_exists($m['photo'])): ?><img class="mem-photo" src="<?= h(media_url($m['photo'])) ?>" alt="" loading="lazy"><?php endif; ?>
      <span class="kind"><?= h(MEMORIAL_KINDS[$m['kind']] ?? '') ?><?= $m['club'] ? ' · ' . h($m['club']) : '' ?></span>
      <h3><?= h($m['name']) ?></h3>
      <span class="when"><?= h($m['passed_text'] ?: fdate($m['passed'])) ?></span>
      <span class="candle"><?= $flame ?><?= (int)$m['candles'] ?> <?= (int)$m['candles'] === 1 ? 'candle' : 'candles' ?></span>
    </a>
  <?php endforeach; ?>
  </div>
<?php endforeach; ?>
</div></section>

<section class="sect alt" id="nominate"><div class="wrap narrow">
  <p class="eyebrow">Remember someone</p>
  <h2>Ask us to remember them</h2>
  <p class="muted">Tell us about a supporter, legend or executive who has passed on. The committee checks every nomination and, where we can, speaks to the family before anything is published.</p>
  <?= err_box($error ?? null) ?>
  <form method="post" action="/memorial" enctype="multipart/form-data" class="form u-mt14"><?= csrf_field() ?><?= hp_field() ?>
    <div class="row2"><label>Their full name<input name="name" required maxlength="120" value="<?= $v('name') ?>"></label>
      <label>They were<select name="kind"><?php foreach (MEMORIAL_KINDS as $k => $l) if ($k !== 'collective'): ?><option value="<?= $k ?>"<?= sel($k, $f['kind'] ?? '') ?>><?= h($l) ?></option><?php endif; ?></select></label></div>
    <div class="row2"><label>Club <small>Optional</small><input name="club" maxlength="80" placeholder="e.g. Orlando Pirates" value="<?= $v('club') ?>"></label>
      <label>Branch or structure <small>Optional</small><input name="branch" maxlength="120" value="<?= $v('branch') ?>"></label></div>
    <div class="row2"><label>Date they passed <small>If known. We remember people on their anniversary.</small><input type="date" name="passed" max="<?= today() ?>" value="<?= $v('passed') ?>"></label>
      <label>Or describe when <small>e.g. Winter 1998</small><input name="passed_text" maxlength="160" value="<?= $v('passed_text') ?>"></label></div>
    <label>Born <small>Optional, e.g. 1952 or 3 March 1952</small><input name="born" maxlength="40" value="<?= $v('born') ?>"></label>
    <label>Their story: why should they be remembered?<textarea name="tribute" rows="6" maxlength="3000" required><?= $v('tribute') ?></textarea></label>
    <label>Photo <small>Optional. Only share a photo the family is happy to see published. It stays private until the tribute is approved.</small><input type="file" name="photo" accept="image/jpeg,image/png,image/webp"></label>
    <label>Anything that helps us confirm the details <small>e.g. an obituary link, the funeral programme, a branch contact</small><input name="evidence" maxlength="600" value="<?= $v('evidence') ?>"></label>
    <?php if (!$user): ?><div class="row2"><label>Your name<input name="submitter_name" maxlength="120" required value="<?= $v('submitter_name') ?>"></label><label>Your email<input type="email" name="submitter_email" required value="<?= $v('submitter_email') ?>"></label></div><?php endif; ?>
    <div class="row2"><label>Your phone <small>Optional, for the committee only</small><input name="submitter_phone" maxlength="20" value="<?= $v('submitter_phone') ?>"></label>
      <label>Your relationship to them<input name="relationship" maxlength="120" placeholder="e.g. Daughter, branch secretary, friend" value="<?= $v('relationship') ?>"></label></div>
    <label>Does the family know about this nomination?<select name="family"><option value="yes"<?= sel('yes', $f['family'] ?? '') ?>>Yes, the family knows and agrees</option><option value="unsure"<?= sel('unsure', $f['family'] ?? '') ?>>I am not sure</option><option value="no"<?= sel('no', $f['family'] ?? '') ?>>No</option></select></label>
    <label class="check"><input type="checkbox" name="consent" value="1" required><span>I understand the committee may contact me and the family, and will not publish anything the family does not want published.</span></label>
    <button class="btn" type="submit">Send to the memorial committee</button>
  </form>
</div></section>
