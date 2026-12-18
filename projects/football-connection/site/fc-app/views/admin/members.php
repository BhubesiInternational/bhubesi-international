<h1>Members</h1><p class="lede"><?= number_format($total) ?> accounts. Treat everything here as confidential (POPIA).</p>
<div class="tabs"><?php foreach (MEMBER_FILTERS as $k => $l): ?><a href="?f=<?= h($k) ?>"<?= $f === $k ? ' aria-current="page"' : '' ?>><?= h($l) ?></a><?php endforeach; ?></div>
<form class="search" method="get"><input type="hidden" name="f" value="<?= h($f) ?>"><input name="q" type="search" placeholder="Name, email, card number or area" value="<?= h($qs) ?>"><button class="btn ghost">Search</button></form>
<div class="card"><div class="table"><table><thead><tr><th>Name</th><th>Email</th><th>Card</th><th>Area</th><th>Status</th><th>Joined</th></tr></thead><tbody>
<?php foreach ($rows as $x): ?><tr>
  <td><a href="/admin/members/<?= (int)$x['id'] ?>"><?= h($x['name'] ?: '—') ?></a><?= $x['is_minor'] ? ' <em class="b warn">U18</em>' : '' ?><?= $x['staff_role'] ? ' <em class="b">' . h(STAFF_LABELS[$x['staff_role']] ?? $x['staff_role']) . '</em>' : '' ?></td>
  <td><?= h($x['email']) ?></td><td><?= h($x['member_code']) ?></td><td><?= h($x['city']) ?></td>
  <td><?= badge($x['status']) ?><?= $x['delete_requested_at'] ? ' <em class="b red">Delete</em>' : '' ?></td><td><?= h(when($x['created'], false)) ?></td></tr>
<?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="6">No members match.</td></tr><?php endif; ?>
</tbody></table></div></div>
