<?php $labels = ['new' => 'New', 'reviewing' => 'Reviewing', 'invited' => 'Invited', 'declined' => 'Declined', 'in_progress' => 'In progress', 'closed' => 'Closed'];
$tones = ['new' => 'info', 'reviewing' => 'warn', 'invited' => 'good', 'declined' => 'bad', 'in_progress' => 'warn', 'closed' => 'neutral']; ?>
<p class="p-lead">Forms sent from the website. Turn an onboarding request into a client file and portal invitation from its page.</p>
<div class="p-tabs" role="tablist">
  <a role="tab" href="/portal/inbox" <?= $tab === 'requests' ? 'aria-selected="true" class="is-active"' : '' ?>>Onboarding requests<?= $counts['requests'] ? ' <span class="p-count">' . $counts['requests'] . '</span>' : '' ?></a>
  <a role="tab" href="/portal/inbox?tab=enquiries" <?= $tab === 'enquiries' ? 'aria-selected="true" class="is-active"' : '' ?>>Enquiries<?= $counts['enquiries'] ? ' <span class="p-count">' . $counts['enquiries'] . '</span>' : '' ?></a>
</div>
<form method="get" class="p-filter"><?php if ($tab === 'enquiries'): ?><input type="hidden" name="tab" value="enquiries"><?php endif; ?>
  <label class="p-field p-field-sm"><span>Status</span><select name="status" data-autosubmit><option value="">All</option><?= select_options(array_intersect_key($labels, array_flip($statuses)), $status) ?></select></label>
  <noscript><button class="p-btn p-btn-ghost" type="submit">Filter</button></noscript>
</form>
<?php if (!$rows): echo empty_state('Nothing here.'); else: ?>
<div class="p-table-wrap"><table class="p-table">
<?php if ($tab === 'requests'): ?>
  <thead><tr><th scope="col">Received</th><th scope="col">Organisation</th><th scope="col">Contact</th><th scope="col">Project</th><th scope="col">Status</th></tr></thead><tbody>
  <?php foreach ($rows as $r): ?><tr>
    <td><?= e(fmt_date($r['created_at'])) ?><small class="p-block p-muted"><?= e($r['reference']) ?></small></td>
    <td><a href="/portal/inbox/request/<?= (int) $r['id'] ?>"><strong><?= e($r['legal_name']) ?></strong></a><small class="p-block p-muted"><?= e($r['entity_type']) ?></small></td>
    <td><?= e($r['contact_person']) ?><small class="p-block p-muted"><?= e($r['email']) ?></small></td>
    <td><?= e($r['project_name']) ?><small class="p-block p-muted"><?= e($r['sector']) ?><?= $r['funding_amount'] !== '' ? ' · ' . e($r['funding_currency'] . ' ' . $r['funding_amount']) : '' ?></small></td>
    <td><?= pill($labels[$r['status']], $tones[$r['status']]) ?></td>
  </tr><?php endforeach; ?>
<?php else: ?>
  <thead><tr><th scope="col">Received</th><th scope="col">From</th><th scope="col">Message</th><th scope="col">Status</th></tr></thead><tbody>
  <?php foreach ($rows as $r): ?><tr>
    <td><?= e(fmt_date($r['created_at'])) ?><small class="p-block p-muted"><?= e($r['reference']) ?></small></td>
    <td><a href="/portal/inbox/enquiry/<?= (int) $r['id'] ?>"><strong><?= e($r['name']) ?></strong></a><small class="p-block p-muted"><?= e($r['organisation'] ?: $r['email']) ?></small></td>
    <td><?= e(mb_strimwidth($r['message'], 0, 120, '…')) ?></td>
    <td><?= pill($labels[$r['status']], $tones[$r['status']]) ?></td>
  </tr><?php endforeach; ?>
<?php endif; ?>
</tbody></table></div>
<?php endif; ?>
