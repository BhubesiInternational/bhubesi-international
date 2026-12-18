<?php require __DIR__ . '/_hero.php'; ?>
<div class="pbody"><div class="wrap">
<div class="pgrid two">
  <div>
    <div class="mcard" aria-label="Membership card">
      <img class="logo" src="/assets/img/logo.png" alt="Football Connection">
      <div class="qr" id="qr" data-url="<?= h($check) ?>"><noscript><small>Card number: <?= h($u['member_code']) ?></small></noscript></div>
      <div class="nm"><?= h($u['name']) ?></div>
      <div class="meta"><span class="code"><?= h($u['member_code']) ?></span><br><?= $branches ? h(implode(' · ', array_column($branches, 'name'))) : 'Supporter' ?><br>Member since <?= h(date('M Y', strtotime($u['created']))) ?><?= $u['status'] !== 'active' ? ' · <b>Pending guardian approval</b>' : '' ?></div>
    </div>
    <div class="pactions u-mt14"><button class="btn ghost" id="printCard" type="button">Print card</button></div>
  </div>
  <div class="pcard">
    <h3>What the code shows</h3>
    <p>Anyone who scans it sees: <b><?= h($shown) ?></b>, whether the membership is active, and the branches you belong to. Nothing else.</p>
    <p class="muted">Tip: take a screenshot so you can show it without data. If you think your card has been copied, contact <?= h(PRIVACY_EMAIL) ?> and we will issue a new number.</p>
  </div>
</div>
</div></div>
