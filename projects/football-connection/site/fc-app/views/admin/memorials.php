<h1>Memorial committee</h1><p class="lede">Approve the relevance and accuracy of each remembrance, honour family wishes, and read every message before it is shown.</p>
<div class="tabs">
  <a href="?tab=nominations"<?= $tab === 'nominations' ? ' aria-current="page"' : '' ?>>Nominations (<?= $nm ?>)</a>
  <a href="?tab=messages"<?= $tab === 'messages' ? ' aria-current="page"' : '' ?>>Candles and messages (<?= $nmsg ?>)</a>
  <a href="?tab=families"<?= $tab === 'families' ? ' aria-current="page"' : '' ?>>Family requests (<?= $nfam ?>)</a>
  <a href="?tab=all"<?= $tab === 'all' ? ' aria-current="page"' : '' ?>>All tributes</a>
</div>
<?php if ($tab === 'messages'): ?>
<div class="qbox">
  <?php if (!$rows): ?><div class="card"><p>Nothing to read.</p></div><?php endif; ?>
  <?php foreach ($rows as $x): ?><div class="qitem"><div><h3>For <?= h($x['mname']) ?></h3><p><b><?= h($x['name']) ?></b> · <?= h(when($x['created'])) ?></p><?= $x['message'] !== '' ? '<div class="pre">' . h($x['message']) . '</div>' : '<p class="muted">Candle only</p>' ?></div>
    <form method="post" class="decide"><?= csrf_field() ?><input type="hidden" name="act" value="msg"><input type="hidden" name="mid" value="<?= (int)$x['id'] ?>"><div class="acts"><button class="btn small" name="decision" value="approve">Show</button><button class="btn small ghost" name="decision" value="reject">Do not show</button></div></form></div>
  <?php endforeach; ?>
</div>
<?php elseif ($tab === 'families'): ?>
<div class="card"><p class="fine">If a family asks for a tribute to be hidden, hide it first and talk afterwards.</p><div class="table"><table><thead><tr><th>Received</th><th>From</th><th>Request</th><th>Status</th></tr></thead><tbody>
  <?php foreach ($rows as $e): ?><tr><td><?= h(when($e['created'])) ?></td><td><?= h($e['name']) ?><br><small><?= h($e['email']) ?></small></td><td><a href="/admin/enquiries/<?= (int)$e['id'] ?>"><?= h($e['topic']) ?></a></td><td><?= badge($e['status']) ?></td></tr><?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="4">No family requests.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php else: ?>
<div class="card"><div class="table"><table><thead><tr><th>Name</th><th>Kind</th><th>Passed</th><th>Family</th><th>Status</th><th>Nominated by</th></tr></thead><tbody>
  <?php foreach ($rows as $m): ?><tr><td><a href="/admin/memorial/<?= (int)$m['id'] ?>"><?= h($m['name']) ?></a></td><td><?= h(MEMORIAL_KINDS[$m['kind']] ?? '') ?></td><td><?= h($m['passed_text'] ?: fdate($m['passed'])) ?></td><td><?= $m['family_ok'] ? 'Agreed' : '—' ?></td><td><?= badge($m['status']) ?></td><td><?= h($m['submitter_name']) ?></td></tr><?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="6">No nominations waiting.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php endif; ?>
