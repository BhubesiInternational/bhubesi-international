<?php /** This client's two agreements. Needs $agreements, $client, $user and $data (the client's onboarding pack). */
$staff = is_staff($user);
$details = agreement_client_details($client, $data ?? null);
$missing = agreement_missing_details($details); ?>
<div class="p-grid p-grid-2">
<?php foreach (AGREEMENTS as $type => $a): $row = $agreements[$type] ?? null; if (!$row) continue; $signed = $row['status'] === 'signed';
  $docUrl = $staff ? '/portal/clients/' . (int) $client['id'] . '/agreements/' . $type : '/portal/agreements/' . $type; ?>
  <article class="p-card p-agreement" id="agreement-<?= e($type) ?>">
    <div class="p-card-head"><h3 class="p-h3"><?= e($a['title']) ?></h3><?= $signed ? pill('Signed', 'good') : pill('Awaiting signature', 'warn') ?></div>
    <p class="p-small p-muted">Reference <code class="p-code"><?= e($row['reference']) ?></code></p>
    <p><?= e($a['summary']) ?></p>
    <dl class="p-dl p-dl-compact">
      <div class="p-dl-wide"><dt>Purpose</dt><dd><?= e($row['purpose']) ?></dd></div>
      <div><dt>Term</dt><dd><?= (int) $row['term_months'] ?> months</dd></div>
      <?php if ($type === 'non_circumvention'): ?><div><dt>Non-circumvention</dt><dd><?= (int) $row['non_circumvention_months'] ?> months per introduction</dd></div>
      <?php else: ?><div><dt>Confidentiality</dt><dd><?= (int) $row['confidentiality_years'] ?> years after the term</dd></div><?php endif; ?>
    </dl>
    <p><a href="<?= e($docUrl) ?>"><?= $signed ? 'Read or print the signed agreement' : 'Read the full agreement' ?></a></p>

    <?php if ($signed): ?>
      <p class="p-small">Signed by <strong><?= e($row['signatory_name']) ?></strong> (<?= e($row['signatory_capacity']) ?>) on <?= e(fmt_date($row['signed_at'], true)) ?>. In force until <?= e(fmt_date($row['effective_until'])) ?>.</p>

    <?php elseif ($staff): ?>
      <details class="p-details"><summary>Set the particulars for this client</summary>
        <form method="post" action="/portal/clients/<?= (int) $client['id'] ?>" class="p-form">
          <?= csrf_field() ?><input type="hidden" name="action" value="particulars"><input type="hidden" name="agreement_type" value="<?= e($type) ?>">
          <label class="p-field"><span>Purpose of the engagement</span><textarea name="purpose" rows="3" maxlength="600" required><?= e($row['purpose']) ?></textarea><small>Completes the sentence "The Parties wish to exchange information for the following purpose only: …"</small></label>
          <div class="p-fields">
            <label class="p-field"><span>Term (months)</span><input type="number" name="term_months" min="1" max="120" value="<?= (int) $row['term_months'] ?>" required></label>
            <?php if ($type === 'non_circumvention'): ?>
              <label class="p-field"><span>Non-circumvention (months)</span><input type="number" name="non_circumvention_months" min="1" max="120" value="<?= (int) $row['non_circumvention_months'] ?>" required></label>
              <input type="hidden" name="confidentiality_years" value="<?= (int) $row['confidentiality_years'] ?>">
            <?php else: ?>
              <label class="p-field"><span>Confidentiality after term (years)</span><input type="number" name="confidentiality_years" min="0" max="20" value="<?= (int) $row['confidentiality_years'] ?>" required></label>
              <input type="hidden" name="non_circumvention_months" value="0">
            <?php endif; ?>
          </div>
          <button class="p-btn p-btn-ghost" type="submit">Save particulars</button>
        </form>
      </details>
      <?php if ($missing): ?><p class="p-small p-muted">The client cannot sign until their pack includes the company's <?= e(implode(', ', $missing)) ?>.</p><?php endif; ?>

    <?php elseif ($missing): ?>
      <div class="p-flash p-flash-info">Before you sign, add the company's <?= e(implode(', ', $missing)) ?> on the <a href="/portal/onboarding?step=company">Company profile</a> step. The agreement is made out to the entity named there.</div>

    <?php else: ?>
      <details class="p-details p-sign"<?= query_str('sign', 30) === $type ? ' open' : '' ?>><summary class="p-btn">Sign this agreement</summary>
        <form method="post" action="/portal/onboarding?step=<?= e($step ?? 'company') ?>" class="p-form">
          <?= csrf_field() ?><input type="hidden" name="action" value="sign"><input type="hidden" name="agreement_type" value="<?= e($type) ?>">
          <p class="p-small">You are signing on behalf of <strong><?= e($details['client_name']) ?></strong> (<?= e($details['client_registration']) ?>). An electronic signature here is binding under the Electronic Communications and Transactions Act. We record the time, your email address, IP address and browser with your signature, and email you a copy.</p>
          <label class="p-field"><span>Full name</span><input name="signatory_name" value="<?= e($client['signatory_name']) ?>" required maxlength="160" autocomplete="name"></label>
          <label class="p-field"><span>Capacity</span><input name="signatory_capacity" value="<?= e($client['signatory_capacity']) ?>" required maxlength="160" placeholder="e.g. Director"></label>
          <label class="p-check"><input type="checkbox" name="accept" value="yes" required> I have read the full agreement (<?= e($row['reference']) ?>) and I am authorised to sign it for the company.</label>
          <label class="p-field"><span>Signature: type your full name again</span><input name="signature" required maxlength="160" class="p-signature" autocomplete="off"></label>
          <button class="p-btn" type="submit">Sign the agreement</button>
        </form>
      </details>
    <?php endif; ?>
  </article>
<?php endforeach; ?>
</div>
