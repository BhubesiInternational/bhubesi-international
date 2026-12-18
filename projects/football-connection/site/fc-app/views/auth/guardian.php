<?php require __DIR__ . '/_hero.php'; ?>
<section class="sect"><div class="wrap narrow"><div class="pcard">
  <dl class="kv"><dt>Member</dt><dd><?= h($u['name']) ?></dd><dt>Date of birth</dt><dd><?= h(fdate($u['dob'])) ?></dd><dt>Email</dt><dd><?= h($u['email']) ?></dd><dt>Guardian</dt><dd><?= h($u['guardian_name']) ?> · <?= h($u['guardian_phone']) ?></dd></dl>
  <h3>How we protect under-18 members</h3>
  <ul>
    <li>Their profile is never public and does not appear in the directory or marketplace.</li>
    <li>They cannot list a business, post opportunities or receive messages from other members.</li>
    <li>Branch executives see only their name and card number, never their phone number or date of birth.</li>
    <li>You can ask us to see, correct or delete their information at any time: <?= h(PRIVACY_EMAIL) ?> (Information Officers: <?= h(INFO_OFFICERS) ?>).</li>
  </ul>
  <form method="post" action="/verify" class="pactions"><?= csrf_field() ?><input type="hidden" name="t" value="<?= h($t) ?>"><input type="hidden" name="u" value="<?= (int)$u['id'] ?>">
    <button class="btn" name="decision" value="approve">I approve this account</button>
    <button class="btn ghost" name="decision" value="decline">I do not approve</button>
  </form>
</div></div></section>
