<?php $m = $metrics; ?>
<p class="p-lead">Good to see you<?= $user['full_name'] ? ', ' . e(explode(' ', $user['full_name'])[0]) : '' ?>. Here is what needs attention.</p>
<div class="p-stats">
  <a class="p-stat" href="/portal/inbox"><span>New onboarding requests</span><strong><?= $m['newRequests'] ?></strong></a>
  <a class="p-stat" href="/portal/inbox?tab=enquiries"><span>New enquiries</span><strong><?= $m['newEnquiries'] ?></strong></a>
  <a class="p-stat" href="/portal/verification"><span>Documents to review</span><strong><?= $m['docsPending'] ?></strong></a>
  <a class="p-stat" href="/portal/committee"><span>Open at committee</span><strong><?= $m['committeeOpen'] ?></strong></a>
</div>
<section class="p-card">
  <h2 class="p-h2">Pipeline</h2>
  <div class="p-pipeline">
  <?php foreach (STAGE_LABELS as $key => $label): ?>
    <a href="/portal/clients?stage=<?= e($key) ?>"><strong><?= (int) ($m['stages'][$key] ?? 0) ?></strong><span><?= e($label) ?></span></a>
  <?php endforeach; ?>
  </div>
</section>
<div class="p-grid p-grid-2">
  <section class="p-card"><div class="p-card-head"><h2 class="p-h2">Active files</h2><a class="p-small" href="/portal/clients">All clients</a></div>
    <?php if (!$queue): echo empty_state('No active client files yet. Invite clients from the website inbox.'); else: ?>
    <ul class="p-list"><?php foreach ($queue as $c): ?>
      <li><a href="/portal/clients/<?= (int) $c['id'] ?>"><strong><?= e($c['company_name']) ?></strong></a> <?= stage_pill($c['stage']) ?>
        <?php if ($c['pending_docs']): ?><small><?= (int) $c['pending_docs'] ?> document<?= $c['pending_docs'] > 1 ? 's' : '' ?> to review</small><?php endif; ?></li>
    <?php endforeach; ?></ul>
    <?php endif; ?>
  </section>
  <section class="p-card"><h2 class="p-h2">Recent client activity</h2>
    <?php if (!$activity): echo empty_state('Nothing yet.'); else: ?>
    <ul class="p-feed"><?php foreach ($activity as $a): ?>
      <li><strong><?= e($a['action']) ?></strong> · <a href="/portal/clients/<?= (int) $a['client_id'] ?>"><?= e($a['company_name'] ?? '') ?></a><small><?= e($a['actor_name'] ?: $a['actor_email']) ?> · <?= e(fmt_date($a['created_at'], true)) ?></small></li>
    <?php endforeach; ?></ul>
    <?php endif; ?>
  </section>
</div>
