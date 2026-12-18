<h1>Approvals</h1><p class="lede">Each decision is emailed to the person and recorded in the activity log.</p>
<?= $err ? '<div class="flash bad">' . h($err) . '</div>' : '' ?>
<?php if (!$rows): ?><div class="card"><p>Nothing waiting. Branch executives approve their own members from their member space.</p></div><?php endif; ?>
<div class="qbox">
<?php foreach ($rows as $r): $ownerOnly = in_array($r['role'], ['partner', 'legend'], true); ?>
  <div class="qitem"><div>
    <h3><?= h(ROLE_LABELS[$r['role']]) ?><?= $r['branch_name'] ? ' · ' . h($r['branch_name']) : '' ?><?= $r['org'] ? ' · ' . h($r['org']) : '' ?></h3>
    <p><b><?= h($r['name']) ?></b> · <?= h($r['email']) ?><?= $r['phone'] ? ' · ' . h($r['phone']) : '' ?><?= $r['city'] ? ' · ' . h($r['city']) : '' ?></p>
    <?php if ($r['detail']): ?><div class="pre"><?= h($r['detail']) ?></div><?php endif; ?>
    <?php if ($r['role'] === 'business'): ?><p>CIPC: <?= h($r['cipc'] ?: 'not registered (optional)') ?><?php if ($r['cipc']): ?> · <a href="https://www.bizportal.gov.za" target="_blank" rel="noopener">Check on BizPortal</a><?php endif; ?></p><?= $r['headline'] ? '<p>' . h($r['headline']) . '</p>' : '' ?><?php endif; ?>
    <?php if ($r['role'] === 'partner' && $r['website']): ?><p><a href="<?= h($r['website']) ?>" target="_blank" rel="noopener"><?= h($r['website']) ?></a></p><?php endif; ?>
    <?php if ($r['role'] === 'branch_exec' && $r['branch_status'] === 'pending'): ?><p><?= badge('pending') ?> This branch is not verified yet.</p><?php endif; ?>
    <?php if ($r['role'] === 'member'): ?><p class="fine">This branch has no executive yet, so the team decides.</p><?php endif; ?>
    <p class="muted">Requested <?= h(when($r['created'])) ?> · member since <?= h(when($r['joined'], false)) ?></p>
  </div>
  <?php if ($ownerOnly && !$owner): ?><div><em class="b warn">Owner decides</em></div>
  <?php else: ?>
  <form method="post" class="decide"><?= csrf_field() ?><input type="hidden" name="rid" value="<?= (int)$r['id'] ?>">
    <?php if ($r['role'] === 'business' && $r['cipc']): ?><label class="check"><input type="checkbox" name="verify_cipc" value="1"> Checked on BizPortal: mark Verified</label><?php endif; ?>
    <?php if ($r['role'] === 'branch_exec' && $r['branch_status'] === 'pending'): ?><label class="check"><input type="checkbox" name="activate_branch" value="1" checked> Also verify and list the branch</label><?php endif; ?>
    <?php if ($r['role'] === 'legend'): ?><label>Link to legend profile<select name="legend_profile"><option value="0">Not yet</option><?php foreach ($legends as $l): ?><option value="<?= (int)$l['id'] ?>"><?= h($l['display_name']) ?></option><?php endforeach; ?></select></label><?php endif; ?>
    <input name="note" maxlength="300" placeholder="Note to the person (optional)">
    <div class="acts"><button class="btn small" name="decision" value="approve">Approve</button><button class="btn small ghost" name="decision" value="decline">Decline</button></div>
  </form>
  <?php endif; ?>
  </div>
<?php endforeach; ?>
</div>
