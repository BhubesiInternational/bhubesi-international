<div class="headrow"><div><h1>Branches</h1><p class="lede">Verify a branch with its leadership before listing it.</p></div><a class="btn" href="/admin/branches?new=1">Add a branch</a></div>
<div class="card"><div class="table"><table><thead><tr><th>Branch</th><th>Region</th><th>Status</th><th>Executives</th><th>Members</th></tr></thead><tbody>
<?php foreach ($rows as $b): ?><tr><td><a href="/admin/branches/<?= (int)$b['id'] ?>"><?= h($b['name']) ?></a></td><td><?= h($b['region']) ?></td><td><?= badge($b['status']) ?></td><td><?= (int)$b['execs'] ?><?= (int)$b['execs'] === 0 && $b['status'] === 'active' ? ' <em class="b warn">Team approves members</em>' : '' ?></td><td><?= (int)$b['members'] ?></td></tr><?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="5">No branches yet.</td></tr><?php endif; ?>
</tbody></table></div></div>
