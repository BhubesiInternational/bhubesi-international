<?php /** @var array $client */ ?>
<p class="p-lead">Eight checkpoints take a project from first contact to financial close. <?= $editable ? 'While your file is at onboarding you can record progress and notes on each one.' : 'Your credit analyst keeps these up to date.' ?></p>
<ol class="p-gates">
<?php foreach ($client['gates'] as $g): ?>
  <li class="p-gate p-gate-<?= e($g['status']) ?>">
    <div class="p-gate-head"><span class="p-gate-num"><?= $g['gate'] + 1 ?></span><strong><?= e(GATE_NAMES[$g['gate']]) ?></strong><?= gate_pill($g['status']) ?>
      <?php if ($g['updated_date']): ?><span class="p-small p-muted"><?= e(fmt_date($g['updated_date'])) ?></span><?php endif; ?></div>
    <?php if ($editable): ?>
      <form method="post" action="<?= e($action) ?>" class="p-form p-form-row p-gate-form"><?= csrf_field() ?>
        <input type="hidden" name="action" value="gate"><input type="hidden" name="gate" value="<?= $g['gate'] ?>">
        <label class="p-field p-field-sm"><span>Status</span><select name="status"><?= select_options(GATE_STATUS_LABELS, $g['status']) ?></select></label>
        <label class="p-field p-grow"><span>Notes</span><input name="notes" value="<?= e($g['notes']) ?>" maxlength="2000"></label>
        <button class="p-btn p-btn-ghost" type="submit">Save</button>
      </form>
    <?php elseif ($g['notes'] !== ''): ?><p class="p-gate-notes"><?= e($g['notes']) ?></p><?php endif; ?>
  </li>
<?php endforeach; ?>
</ol>
