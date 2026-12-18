<?php require __DIR__ . '/_hero.php'; ?>
<div class="pbody"><div class="wrap">
<?php partial('journey', ['tracks' => $tracks, 'next' => $next, 'welcome' => $welcome]); ?>
<div class="stats">
  <div class="stat"><b><?= count($approved) ?></b><span>Active roles</span></div>
  <div class="stat"><b><?= count($branchIds) ?></b><span>Branches</span></div>
  <div class="stat"><b><?= count($pending) ?></b><span>Requests waiting</span></div>
  <div class="stat"><b><?= h($u['member_code']) ?></b><span>Card number</span></div>
</div>
<?php if ($quotes || $joinReq): ?><div class="pflash info u-mt14"><?= $quotes ? '<a href="/my/business">' . $quotes . ' new quote request' . ($quotes > 1 ? 's' : '') . '</a> for your business. ' : '' ?><?= $joinReq ? $joinReq . ' supporter' . ($joinReq > 1 ? 's are' : ' is') . ' waiting to join your branch.' : '' ?></div><?php endif; ?>

<div class="section-h"><h2>Your roles</h2><a class="btn small ghost" href="/my/roles">Add a role</a></div>
<div class="pgrid">
<?php foreach ($roles as $r): if (in_array($r['status'], ['ended', 'rejected'], true)) continue; ?>
  <div class="pcard"><h3><?= h(ROLE_LABELS[$r['role']] ?? $r['role']) ?></h3><?php if ($r['branch_name'] || $r['profile_name']): ?><p class="muted"><?= h($r['branch_name'] ?: $r['profile_name']) ?></p><?php endif; ?><div><?= status_badge($r['status']) ?></div>
    <?php if ($r['role'] === 'branch_exec' && $r['status'] === 'approved'): ?><a class="btn small" href="/my/branch/<?= (int)$r['branch_id'] ?>">Manage branch</a><?php endif; ?>
    <?php if ($r['role'] === 'business' && $r['status'] === 'approved'): ?><a class="btn small" href="/my/business">Manage business</a><?php endif; ?>
    <?php if ($r['role'] === 'partner' && $r['status'] === 'approved'): ?><a class="btn small" href="/my/partner">Partner view</a><?php endif; ?>
    <?php if ($r['role'] === 'member' && $r['status'] === 'approved' && $r['branch_slug']): ?><a class="btn small ghost" href="/branches/<?= h($r['branch_slug']) ?>">Branch page</a><?php endif; ?>
  </div>
<?php endforeach; ?>
</div>

<div class="section-h"><h2>From your branches</h2><a class="btn small ghost" href="/branches#directory">Find a branch</a></div>
<?php if (!$branchIds): ?>
  <div class="pcard"><p>You have not joined a branch yet. Branches are where supporters organise, meet and look after one another.</p><div class="pactions"><a class="btn" href="/my/roles#join-branch">Join your branch</a></div></div>
<?php elseif (!$posts): ?><p class="empty">No notices or events from your branches yet.</p>
<?php else: ?><div class="pgrid"><?php foreach ($posts as $p): ?>
  <article class="pcard"><span class="eyebrow"><?= h($p['kind'] === 'event' ? 'Event' : 'Notice') ?> · <?= h($p['branch_name']) ?></span><h3><?= h($p['title']) ?></h3>
  <?php if ($p['kind'] === 'event'): ?><p class="muted"><?= h(fdate($p['event_date'])) ?><?= $p['location'] ? ' · ' . h($p['location']) : '' ?></p><?php endif; ?>
  <p><?= nl2br(h(excerpt($p['body'], 280))) ?></p><a href="/branches/<?= h($p['slug']) ?>">Open branch page</a></article>
<?php endforeach; ?></div><?php endif; ?>

<div class="section-h"><h2>More to explore</h2></div>
<div class="pgrid">
  <a class="pcard link" href="/my/card"><h3>Your membership card</h3><p class="muted">A digital card with a QR code that branches can scan.</p></a>
  <?php if (!$u['is_minor']): ?><a class="pcard link" href="/my/profile"><h3><?= $prof && $prof['status'] === 'published' ? 'Update your public profile' : 'Create your public profile' ?></h3><p class="muted">Optional. You choose what other supporters can see.</p></a><?php endif; ?>
  <a class="pcard link" href="/marketplace"><h3>Support supporter businesses</h3><p class="muted">Find businesses in the network and request quotes.</p></a>
  <a class="pcard link" href="/opportunities"><h3>Opportunities</h3><p class="muted">Trials, jobs, events and volunteering.</p></a>
  <a class="pcard link" href="/memorial"><h3>Memorial</h3><p class="muted">Remember those who walked with us, and nominate someone.</p></a>
</div>
</div></div>
