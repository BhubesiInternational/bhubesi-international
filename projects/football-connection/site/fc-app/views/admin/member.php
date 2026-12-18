<?php $id = (int)$x['id'];
$info = ['Email' => $x['email'], 'Member number' => $x['member_code'], 'Date of birth' => fdate($x['dob']) . ($x['dob'] ? ' (' . age_on($x['dob']) . ')' : ''), 'Mobile' => $x['phone'], 'WhatsApp' => $x['whatsapp'] ?? '', 'Area' => $x['city'], 'Club' => $x['club'], 'Joined' => when($x['created']), 'Last sign-in' => when($x['last_login'] ?: null), 'Privacy consent' => when($x['popia_consent_at'] ?: null), 'News emails' => $x['updates_opt_in'] ? 'Yes' : 'No', 'Team role' => STAFF_LABELS[$x['staff_role']] ?? '—']; ?>
<p class="crumbs"><a href="/admin/members">Members</a> / <?= h($x['name'] ?: $x['email']) ?></p>
<h1><?= h($x['name'] ?: $x['email']) ?> <?= badge($x['status']) ?></h1>
<?= $err ? '<div class="flash bad">' . h($err) . '</div>' : '' ?>
<div class="split"><div class="card"><div class="table"><table class="kv"><tbody>
<?php foreach ($info as $k => $v): ?><tr><td><?= h($k) ?></td><td><?= h((string)$v) ?></td></tr><?php endforeach; ?>
<?php if ($x['is_minor']): ?><tr><td>Guardian</td><td><?= h($x['guardian_name']) ?> · <?= h($x['guardian_email']) ?> · <?= h($x['guardian_phone']) ?><br><?= $x['guardian_consent_at'] ? 'Approved ' . h(when($x['guardian_consent_at'])) : badge('pending') ?></td></tr><?php endif; ?>
</tbody></table></div>
<div class="row mt12">
<?php if (in_array($x['status'], ['active', 'guardian_pending'], true)): ?><form method="post" class="row"><?= csrf_field() ?><input type="hidden" name="act" value="suspend"><input name="note" placeholder="Reason (recorded)" maxlength="200" class="w220"><button class="btn small ghost red-t">Suspend</button></form><?php endif; ?>
<?= $x['status'] === 'suspended' ? action_btn('restore', 'Restore') : '' ?>
<?= $x['status'] === 'unverified' ? action_btn('resend_verify', 'Resend confirmation email') : '' ?>
</div></div>
<div>
  <div class="card"><h2>Roles</h2><div class="table"><table><tbody>
  <?php foreach ($roles as $r): ?><tr><td><?= h(ROLE_LABELS[$r['role']] ?? $r['role']) ?><?= !empty($r['branch_name']) ? ' · ' . h($r['branch_name']) : '' ?></td><td><?= badge($r['status']) ?></td><td><?= h($r['decided_by']) ?></td></tr><?php endforeach; ?>
  </tbody></table></div></div>
  <div class="card"><h2>Private documents</h2>
  <?php if (!$docs): ?><p class="fine">None.</p><?php endif; ?>
  <?php foreach ($docs as $d): ?><p><a href="/my/files/<?= (int)$d['id'] ?>" target="_blank" rel="noopener"><?= h($d['label']) ?></a> · <?= h(when($d['created'], false)) ?></p><?php endforeach; ?>
  <p class="fine">Opening a document is recorded in the activity log.</p></div>
  <?php if ($x['delete_requested_at'] || $owner): ?>
  <div class="card danger"><h2>Delete account</h2>
    <?php if ($x['delete_requested_at']): ?><p><b>The member asked for deletion on <?= h(when($x['delete_requested_at'], false)) ?>.</b> We promise to complete this within 30 days (POPIA). Due by <?= h(date('j F Y', strtotime($x['delete_requested_at'] . ' +30 days'))) ?>.</p><?php endif; ?>
    <?php if ($owner && $x['staff_role'] !== 'owner'): ?><form method="post"><?= csrf_field() ?><input type="hidden" name="act" value="delete"><label class="check"><input type="checkbox" name="confirm" value="yes" required> Permanently delete this account, profile, roles and documents</label><button class="btn small red">Delete permanently</button></form>
    <?php else: ?><p class="fine">Only the owner can complete deletions.</p><?php endif; ?>
  </div>
  <?php endif; ?>
</div></div>
