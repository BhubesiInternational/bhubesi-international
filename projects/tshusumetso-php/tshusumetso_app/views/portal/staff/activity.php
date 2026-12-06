<p class="p-lead">Every action in the portal, newest first: <?= number_format($total) ?> entries.</p>
<form method="get" class="p-filter">
  <label class="p-field p-grow"><span>Search</span><input type="search" name="q" value="<?= e($q) ?>" placeholder="Person, action, detail or company"></label>
  <button class="p-btn p-btn-ghost" type="submit">Search</button>
</form>
<?php if (!$rows): echo empty_state('No entries.'); else: ?>
<div class="p-table-wrap"><table class="p-table p-table-sm">
  <thead><tr><th scope="col">When</th><th scope="col">Who</th><th scope="col">Action</th><th scope="col">Client file</th><th scope="col">IP</th></tr></thead><tbody>
  <?php foreach ($rows as $a): ?><tr>
    <td class="p-nowrap"><?= e(fmt_date($a['created_at'], true)) ?></td>
    <td><?= e($a['actor_name'] ?: '—') ?><small class="p-block p-muted"><?= e($a['actor_email']) ?><?= $a['actor_role'] ? ' · ' . e(ROLE_LABELS[$a['actor_role']] ?? $a['actor_role']) : '' ?></small></td>
    <td><strong><?= e($a['action']) ?></strong><?= $a['detail'] !== '' ? '<small class="p-block p-muted">' . e($a['detail']) . '</small>' : '' ?></td>
    <td><?= $a['client_id'] ? '<a href="/portal/clients/' . (int) $a['client_id'] . '">' . e($a['company_name'] ?? '#' . $a['client_id']) . '</a>' : '—' ?></td>
    <td class="p-small p-muted"><?= e($a['ip']) ?></td>
  </tr><?php endforeach; ?>
</tbody></table></div>
<?php if ($pages > 1): $qs = $q !== '' ? '&q=' . rawurlencode($q) : ''; ?>
<nav class="p-pager" aria-label="Pages">
  <?php if ($page > 1): ?><a href="?page=<?= $page - 1 . $qs ?>">← Newer</a><?php endif; ?>
  <span>Page <?= $page ?> of <?= $pages ?></span>
  <?php if ($page < $pages): ?><a href="?page=<?= $page + 1 . $qs ?>">Older →</a><?php endif; ?>
</nav>
<?php endif; ?>
<?php endif; ?>
