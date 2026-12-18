<h1>Team</h1><p class="lede">Only the owner, <b><?= h(OWNER_EMAIL) ?></b>, can see this page.</p>
<?= $err ? '<div class="flash bad">' . h($err) . '</div>' : '' ?>
<form method="post" class="card form"><?= csrf_field() ?><input type="hidden" name="act" value="invite"><h2>Add a team member</h2>
  <div class="grid2"><label>Name<input name="name" maxlength="120"></label><label>Email<input type="email" name="email" required></label>
  <label>Role<select name="role"><option value="moderator">Moderator: approvals, members, branches, memorial, moderation, rights</option><option value="editor">Editor: videos, site notice, legend profiles</option></select></label></div>
  <div class="row"><button class="btn">Add or invite</button></div>
  <p class="fine">Existing members get access straight away. New people receive an email to set a password (valid for 3 days). No existing account is ever deleted.</p></form>
<div class="card"><h2>People with team access</h2><div class="table"><table><thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Last sign-in</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $x): ?><tr><td><?= h($x['name']) ?></td><td><?= h($x['email']) ?></td><td><?= h(STAFF_LABELS[$x['staff_role']] ?? $x['staff_role']) ?></td><td><?= badge($x['status']) ?></td><td><?= h(when($x['last_login'] ?: null)) ?></td>
<td class="acts"><?php if ($x['staff_role'] !== 'owner'): $other = $x['staff_role'] === 'editor' ? 'moderator' : 'editor'; ?>
  <?= action_btn('change', 'Make ' . STAFF_LABELS[$other], ['email' => $x['email'], 'role' => $other]) ?>
  <?= $x['status'] === 'invited' ? action_btn('resend', 'Resend invite', ['email' => $x['email']]) : '' ?>
  <?= action_btn('revoke', 'Remove access', ['email' => $x['email']], 'small ghost red-t', 'Remove team access for ' . $x['email'] . '?') ?>
<?php endif; ?></td></tr><?php endforeach; ?>
</tbody></table></div></div>
