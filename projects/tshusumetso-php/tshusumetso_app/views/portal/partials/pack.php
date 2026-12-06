<?php /** Read-only view of an onboarding pack. Needs $data. */ ?>
<dl class="p-dl">
<?php foreach (COMPANY_FIELDS as $f): $v = trim((string) ($data[$f['key']] ?? '')); ?>
  <div class="<?= !empty($f['span']) ? 'p-dl-wide' : '' ?>"><dt><?= e($f['label']) ?></dt><dd><?= $v === '' ? '<span class="p-muted">—</span>' : nl2br(e(($f['type'] ?? '') === 'date' ? (fmt_date($v) ?: $v) : $v)) ?></dd></div>
<?php endforeach; ?>
</dl>
<?php foreach (ONBOARDING_LISTS as $key => $list): $rows = $data[$key] ?? []; ?>
  <h3 class="p-h3"><?= e($list['label']) ?> <span class="p-muted p-small">(<?= count($rows) ?>)</span></h3>
  <?php if (!$rows): ?><p class="p-muted p-small">None entered.</p><?php else: ?>
  <div class="p-table-wrap"><table class="p-table p-table-sm"><thead><tr><?php foreach ($list['fields'] as $f): ?><th scope="col"><?= e($f['label']) ?></th><?php endforeach; ?></tr></thead><tbody>
  <?php foreach ($rows as $row): ?><tr><?php foreach ($list['fields'] as $f): ?><td><?= nl2br(e($row[$f['key']] ?? '')) ?></td><?php endforeach; ?></tr><?php endforeach; ?>
  </tbody></table></div>
  <?php endif; ?>
<?php endforeach; ?>
