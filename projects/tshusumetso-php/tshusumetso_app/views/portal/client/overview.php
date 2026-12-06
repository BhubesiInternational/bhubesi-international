<?php $s = $stats; $stage = $client['stage'];
$steps = [
  ['Complete the onboarding pack and sign the NDA', $s['onboardingSubmitted'] && $s['agreementsSigned'], '/portal/onboarding', ($s['onboardingSubmitted'] ? 'Pack submitted' : 'Pack not yet submitted') . ' · ' . ($s['agreementsSigned'] ? 'both agreements signed' : (($s['ndaSigned'] || $s['ncSigned']) ? '1 of 2 agreements signed' : 'agreements not yet signed'))],
  ['Upload your verification documents', $stage !== 'onboarding', '/portal/documents', $s['documentsTotal'] . ' uploaded' . ($stage === 'onboarding' ? ' · submit the pack when ready' : ' · pack submitted')],
  ['Verification and credit committee', in_array($stage, ['approved', 'declined'], true), '/portal/submission', STAGE_LABELS[$stage]],
]; ?>
<p class="p-lead">Welcome<?= $user['full_name'] ? ', ' . e(explode(' ', $user['full_name'])[0]) : '' ?>. This is your file for <strong><?= e($client['company_name']) ?></strong>. <?= stage_pill($stage) ?></p>

<ol class="p-journey">
<?php foreach ($steps as $i => [$label, $done, $href, $detail]): ?>
  <li class="<?= $done ? 'is-done' : '' ?>"><a href="<?= e($href) ?>"><span class="p-journey-n"><?= $done ? '✓' : $i + 1 ?></span><span><strong><?= e($label) ?></strong><small><?= e($detail) ?></small></span></a></li>
<?php endforeach; ?>
</ol>

<div class="p-stats">
  <div class="p-stat"><span>Documents</span><strong><?= $s['documentsTotal'] ?></strong></div>
  <div class="p-stat"><span>Verified</span><strong><?= $s['verified'] ?></strong></div>
  <div class="p-stat"><span>Queries</span><strong><?= $s['rejected'] ?></strong></div>
  <div class="p-stat"><span>Checkpoints complete</span><strong><?= $s['gatesComplete'] ?>/8</strong></div>
</div>

<?php if ($s['rejected'] > 0 && in_array($stage, ['onboarding', 'verification'], true)): ?>
  <div class="p-flash p-flash-error">Your credit analyst has raised a query on <?= $s['rejected'] ?> document<?= $s['rejected'] > 1 ? 's' : '' ?>. <a href="/portal/documents">See what is needed</a>.</div>
<?php endif; ?>

<div class="p-grid p-grid-2">
  <section class="p-card"><div class="p-card-head"><h2 class="p-h2">Checkpoints</h2><a href="/portal/gates" class="p-small">All checkpoints</a></div>
    <ol class="p-mini-gates"><?php foreach ($client['gates'] as $g): ?><li class="p-gate-<?= e($g['status']) ?>"><span><?= e(GATE_NAMES[$g['gate']]) ?></span><?= gate_pill($g['status']) ?></li><?php endforeach; ?></ol>
  </section>
  <section class="p-card"><h2 class="p-h2">Recent activity</h2>
    <?php if (!$activity): echo empty_state('Nothing yet.'); else: ?>
    <ul class="p-feed"><?php foreach (array_slice($activity, 0, 8) as $a): ?><li><strong><?= e($a['action']) ?></strong><?= $a['detail'] !== '' ? ' · ' . e($a['detail']) : '' ?><small><?= e($a['actor_name'] ?: $a['actor_email']) ?> · <?= e(fmt_date($a['created_at'], true)) ?></small></li><?php endforeach; ?></ul>
    <?php endif; ?>
  </section>
</div>
