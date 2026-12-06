<?php /** The two agreements: status, terms, signing form for the client, evidence for staff. Needs $agreements, $client, $user. */
$staff = is_staff($user); ?>
<div class="p-grid p-grid-2">
<?php foreach (AGREEMENTS as $type => $a): $row = $agreements[$type] ?? null; $signed = ($row['status'] ?? '') === 'signed'; ?>
  <article class="p-card p-agreement">
    <div class="p-card-head"><h3 class="p-h3"><?= e($a['title']) ?></h3><?= $signed ? pill('Signed', 'good') : pill('Awaiting signature', 'warn') ?></div>
    <p class="p-small p-muted"><?= e($a['term']) ?></p>
    <p><?= e($a['body']) ?></p>
    <?php if ($signed): ?>
      <p class="p-small">Signed by <strong><?= e($row['signatory_name']) ?></strong> (<?= e($row['signatory_capacity']) ?>) on <?= e(fmt_date($row['signed_at'], true)) ?>. In force until <?= e(fmt_date($row['effective_until'])) ?>.</p>
      <?php if ($staff): ?><p class="p-small p-muted">Evidence: <?= e($row['signatory_email']) ?> · IP <?= e($row['signer_ip']) ?> · <?= e(mb_strimwidth($row['signer_user_agent'], 0, 90, '…')) ?></p><?php endif; ?>
    <?php elseif (!$staff): ?>
      <details class="p-details p-sign"<?= query_str('sign', 30) === $type ? ' open' : '' ?>><summary class="p-btn">Review and sign</summary>
        <form method="post" action="/portal/onboarding?step=<?= e($step ?? 'company') ?>" class="p-form">
          <?= csrf_field() ?><input type="hidden" name="action" value="sign"><input type="hidden" name="agreement_type" value="<?= e($type) ?>">
          <p class="p-small">Signing here is a binding electronic signature under the Electronic Communications and Transactions Act. We record the time, your IP address and browser with your signature.</p>
          <label class="p-field"><span>Full name</span><input name="signatory_name" value="<?= e($client['signatory_name']) ?>" required maxlength="160" autocomplete="name"></label>
          <label class="p-field"><span>Capacity</span><input name="signatory_capacity" value="<?= e($client['signatory_capacity']) ?>" required maxlength="160" placeholder="e.g. Director"></label>
          <label class="p-field"><span>Signature: type your full name again</span><input name="signature" required maxlength="160" class="p-signature" autocomplete="off"></label>
          <button class="p-btn" type="submit">Sign the agreement</button>
        </form>
      </details>
    <?php endif; ?>
  </article>
<?php endforeach; ?>
</div>
