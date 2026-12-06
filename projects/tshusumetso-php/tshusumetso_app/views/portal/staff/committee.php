<p class="p-lead">Packs released to the credit committee. Record the committee's decision on each; the client is told the outcome by email.</p>
<?php if ($ready): ?><div class="p-flash p-flash-info">Ready to release: <?php foreach ($ready as $i => $r): ?><?= $i ? ', ' : '' ?><a href="/portal/clients/<?= (int) $r['id'] ?>#release"><?= e($r['company_name']) ?></a><?php endforeach; ?>.</div><?php endif; ?>
<div class="p-tabs"><a href="/portal/committee" <?= $open ? 'class="is-active" aria-current="page"' : '' ?>>Open</a><a href="/portal/committee?show=all" <?= !$open ? 'class="is-active" aria-current="page"' : '' ?>>All submissions</a></div>
<?php if (!$rows): echo empty_state($open ? 'Nothing is waiting for a decision.' : 'No submissions yet.'); endif; ?>
<?php foreach ($rows as $r): $docs = json_list($r['documents_summary']); ?>
<article class="p-card p-submission">
  <div class="p-card-head">
    <div><code class="p-code"><?= e($r['reference']) ?></code> <a href="/portal/clients/<?= (int) $r['client_id'] ?>"><strong><?= e($r['company_name']) ?></strong></a></div>
    <?= decision_pill($r['status']) ?>
  </div>
  <p class="p-small p-muted">Released <?= e(fmt_date($r['submitted_at'], true)) ?> by <?= e($r['submitted_by_email']) ?> · <?= (int) $r['documents_count'] ?> documents · <?= e($r['purge_summary']) ?></p>
  <?php if ($docs): ?><details class="p-details"><summary>Documents considered</summary><ul class="p-small"><?php foreach ($docs as $d): ?><li><?= e($d['title'] ?? '') ?> <span class="p-muted">(<?= e($d['category'] ?? '') ?>)</span></li><?php endforeach; ?></ul></details><?php endif; ?>
  <?php if ($r['decided_at']): ?><p class="p-small"><strong>Decision notes:</strong> <?= nl2br(e($r['decision_notes'] ?: '—')) ?> <span class="p-muted">— <?= e($r['decided_by_email']) ?>, <?= e(fmt_date($r['decided_at'], true)) ?></span></p><?php endif; ?>
  <?php if (in_array($r['status'], ['submitted', 'in_review'], true)): ?>
  <form method="post" class="p-form p-form-row"><?= csrf_field() ?><input type="hidden" name="submission_id" value="<?= (int) $r['id'] ?>">
    <label class="p-field p-field-sm"><span>Decision</span><select name="status"><?= select_options(['in_review' => 'In review', 'approved' => 'Approved', 'declined' => 'Declined', 'referred' => 'Referred back'], $r['status'] === 'submitted' ? 'in_review' : $r['status']) ?></select></label>
    <label class="p-field p-grow"><span>Committee notes <small>(required for a final decision)</small></span><input name="notes" value="<?= e($r['decision_notes'] ?? '') ?>" maxlength="4000"></label>
    <button class="p-btn" type="submit" data-confirm-final>Record</button>
  </form>
  <?php endif; ?>
</article>
<?php endforeach; ?>
