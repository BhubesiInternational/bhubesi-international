<?php $stage = $client['stage']; ?>
<p class="p-lead">Where your application stands. <?= stage_pill($stage) ?></p>
<ol class="p-timeline">
  <li class="<?= $stats['onboardingSubmitted'] && $stats['agreementsSigned'] ? 'is-done' : 'is-current' ?>"><strong>Onboarding</strong><span>Company pack and agreements.</span></li>
  <li class="<?= in_array($stage, ['committee', 'approved', 'declined'], true) ? 'is-done' : ($stage === 'verification' ? 'is-current' : '') ?>"><strong>Verification</strong><span>A credit analyst checks each document.<?= $stage === 'verification' ? ' ' . $stats['verified'] . ' of ' . $stats['documentsTotal'] . ' verified so far.' : '' ?></span></li>
  <li class="<?= in_array($stage, ['approved', 'declined'], true) ? 'is-done' : ($stage === 'committee' ? 'is-current' : '') ?>"><strong>Credit committee</strong><span>The committee considers the verified pack.</span></li>
  <li class="<?= $stage === 'approved' ? 'is-done' : '' ?>"><strong>Outcome</strong><span><?= $stage === 'approved' ? 'Approved. Your credit analyst will contact you about structuring and financial close.' : ($stage === 'declined' ? 'Declined. Your credit analyst will contact you to explain the decision.' : 'Recorded here once the committee decides.') ?></span></li>
</ol>
<?php if ($submission): ?>
<section class="p-card">
  <h2 class="p-h2">Committee submission</h2>
  <dl class="p-dl">
    <div><dt>Reference</dt><dd><code class="p-code"><?= e($submission['reference']) ?></code></dd></div>
    <div><dt>Submitted</dt><dd><?= e(fmt_date($submission['submitted_at'])) ?></dd></div>
    <div><dt>Status</dt><dd><?= decision_pill($submission['status']) ?></dd></div>
    <div><dt>Documents considered</dt><dd><?= (int) $submission['documents_count'] ?></dd></div>
  </dl>
  <p class="p-small p-muted">Your uploaded files were deleted from the portal when the pack was released to the committee: <?= e($submission['purge_summary']) ?>.</p>
</section>
<?php else: ?>
  <?= empty_state('Nothing has gone to the credit committee yet.') ?>
<?php endif; ?>
