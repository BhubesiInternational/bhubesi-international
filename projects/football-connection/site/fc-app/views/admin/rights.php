<h1>Rights clearance</h1><p class="lede">Nothing is released until it is cleared. Check who owns the footage, image, logo or music, and that everyone shown has consented.</p>
<div class="qbox">
<?php if (!$rows): ?><div class="card"><p>No requests yet.</p></div><?php endif; ?>
<?php foreach ($rows as $r): ?><div class="qitem"><div>
  <h3><?= h($r['title']) ?> <?= badge($r['status']) ?></h3>
  <p><?= h(ASSET_TYPES[$r['asset_type']] ?? '') ?> · <?= h($r['usage_scope']) ?> · <?= h($r['territory']) ?></p>
  <p><b><?= h($r['name'] ?? 'Deleted member') ?></b> <?= h($r['email'] ?? '') ?> · <?= h(when($r['created'])) ?></p>
  <?= $r['description'] ? '<div class="pre">' . h($r['description']) . '</div>' : '' ?>
  <?php if ($r['file']): ?><p><a href="/my/files/<?= (int)$r['id'] ?>?k=rights" target="_blank" rel="noopener">Open attachment</a></p><?php endif; ?>
  <?php if ($r['reviewed_by']): ?><p class="muted">Reviewed by <?= h($r['reviewed_by']) ?>, <?= h(when($r['reviewed_at'])) ?></p><?php endif; ?>
  </div>
  <form method="post" class="decide"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><textarea name="notes" rows="2" maxlength="1000" placeholder="Notes for the requester"><?= h($r['reviewer_notes']) ?></textarea>
    <div class="acts"><button class="btn small" name="status" value="cleared">Clear</button><button class="btn small ghost" name="status" value="in_review">In review</button><button class="btn small ghost red-t" name="status" value="rejected">Decline</button></div></form>
</div><?php endforeach; ?>
</div>
