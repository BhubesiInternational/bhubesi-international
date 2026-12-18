<?php require __DIR__ . '/_hero.php'; ?>
<div class="pbody"><div class="wrap">
<?= err_box($err) ?>
<?php if ($others): ?><div class="chips"><?php foreach ($others as $o): ?><a class="chipf" href="/my/branch/<?= (int)$o['id'] ?>"<?= (int)$o['id'] === $bid ? ' aria-current="page"' : '' ?>><?= h($o['name']) ?></a><?php endforeach; ?></div><?php endif; ?>
<?php if ($b['status'] !== 'active'): ?><div class="pflash info">This branch is waiting for verification by Football Connection, so it is not listed publicly yet.</div><?php endif; ?>
<div class="section-h"><h2>Requests to join (<?= count($req) ?>)</h2><a class="btn small ghost" href="/branches/<?= h($b['slug']) ?>">Public branch page</a></div>
<?php if (!$req): ?><p class="empty">No requests waiting.</p><?php else: ?><div class="ptable"><table><thead><tr><th>Name</th><th>Note</th><th>Asked</th><th>Decision</th></tr></thead><tbody>
<?php foreach ($req as $r): ?><tr><td><?= h($r['name']) ?></td><td><?= h($r['detail']) ?></td><td><?= h(when($r['created'], false)) ?></td><td><form method="post" action="/my/branch/<?= $bid ?>" class="pactions"><?= csrf_field() ?><input type="hidden" name="act" value="decide"><input type="hidden" name="rid" value="<?= (int)$r['id'] ?>"><input class="note-in" name="note" maxlength="200" placeholder="Note (optional)"><button class="btn small" name="decision" value="approve">Approve</button><button class="btn small ghost" name="decision" value="decline">Decline</button></form></td></tr><?php endforeach; ?>
</tbody></table></div><?php endif; ?>

<div class="section-h"><h2>Post a notice or event</h2></div>
<form method="post" action="/my/branch/<?= $bid ?>" class="pcard pform wide"><?= csrf_field() ?><input type="hidden" name="act" value="post">
  <div class="row2"><label>Type<select name="kind"><option value="notice">Notice</option><option value="event">Event</option></select></label><label>Title<input name="title" required maxlength="140"></label></div>
  <div class="row2"><label>Event date <small>Events only</small><input type="date" name="event_date"></label><label>Where<input name="location" maxlength="160"></label></div>
  <label>Message<textarea name="body" rows="4" maxlength="3000"></textarea></label>
  <label class="check"><input type="checkbox" name="public" value="1"> <span>Show on the public branch page (otherwise members only)</span></label>
  <label class="check"><input type="checkbox" name="email_members" value="1"> <span>Also email it to all members of the branch</span></label>
  <button class="btn">Post</button></form>
<?php if ($posts): ?><div class="ptable u-mt14"><table><tbody><?php foreach ($posts as $p): ?><tr><td><?= h($p['kind'] === 'event' ? 'Event ' . fdate($p['event_date']) : 'Notice') ?></td><td><?= h($p['title']) ?></td><td><?= $p['members_only'] ? 'Members' : 'Public' ?></td><td><form method="post" action="/my/branch/<?= $bid ?>" class="inline"><?= csrf_field() ?><input type="hidden" name="act" value="del_post"><input type="hidden" name="pid" value="<?= (int)$p['id'] ?>"><button class="btn small ghost">Remove</button></form></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?>

<div class="section-h"><h2>Members (<?= count($members) ?>)</h2></div>
<div class="ptable"><table><thead><tr><th>Name</th><th>Card number</th><th>Role</th><th>Since</th><th></th></tr></thead><tbody>
<?php foreach ($members as $m): ?><tr><td><?= h($m['name']) ?></td><td><?= h($m['member_code']) ?></td><td><?= $m['role'] === 'branch_exec' ? 'Executive' : 'Member' ?></td><td><?= h(when($m['decided_at'], false)) ?></td><td><?php if ($m['role'] === 'member'): ?><form method="post" action="/my/branch/<?= $bid ?>" class="inline" data-confirm="Remove this member from the branch?"><?= csrf_field() ?><input type="hidden" name="act" value="remove"><input type="hidden" name="rid" value="<?= (int)$m['id'] ?>"><button class="btn small ghost">Remove</button></form><?php endif; ?></td></tr><?php endforeach; ?>
</tbody></table></div>

<div class="section-h"><h2>Branch details</h2></div>
<form method="post" action="/my/branch/<?= $bid ?>" class="pcard pform wide"><?= csrf_field() ?><input type="hidden" name="act" value="details">
  <div class="row2"><label>Where you meet<input name="meeting_place" maxlength="160" value="<?= h($b['meeting_place']) ?>"></label><label>When you meet<input name="meeting_time" maxlength="120" value="<?= h($b['meeting_time']) ?>"></label></div>
  <label>About the branch<textarea name="about" rows="3" maxlength="800"><?= h($b['about']) ?></textarea></label>
  <label>WhatsApp group invite link <small>Shown to approved members only</small><input name="whatsapp_link" maxlength="200" placeholder="https://chat.whatsapp.com/…" value="<?= h($b['whatsapp_link']) ?>"></label>
  <p class="muted">Branches do not collect or hold money on the platform.</p>
  <button class="btn ghost">Save details</button></form>
</div></div>
