<?php require __DIR__ . '/_hero.php';
$opt = fn($list) => implode('', array_map(fn($b) => '<option value="' . (int)$b['id'] . '">' . h($b['name'] . ($b['city'] ? ' · ' . $b['city'] : '')) . '</option>', $list)); ?>
<div class="pbody"><div class="wrap">
<?= err_box($err) ?>
<div class="ptable"><table><thead><tr><th>Role</th><th>Branch or organisation</th><th>Status</th><th>Requested</th><th></th></tr></thead><tbody>
<?php foreach ($mine as $r): ?><tr><td><?= h(ROLE_LABELS[$r['role']] ?? $r['role']) ?></td><td><?= h($r['branch_name'] ?: ($r['profile_name'] ?? '')) ?><?= $r['decision_note'] ? '<br><small class="muted">' . h($r['decision_note']) . '</small>' : '' ?></td><td><?= status_badge($r['status']) ?></td><td><?= h(when($r['created'], false)) ?></td>
<td><?php if ($r['role'] !== 'supporter' && in_array($r['status'], ['approved', 'pending'], true)): ?><form method="post" action="/my/roles" class="inline" data-confirm="End this role?"><?= csrf_field() ?><input type="hidden" name="role" value="leave"><input type="hidden" name="rid" value="<?= (int)$r['id'] ?>"><button class="btn small ghost"><?= $r['status'] === 'pending' ? 'Cancel' : 'Leave' ?></button></form><?php endif; ?></td></tr>
<?php endforeach; ?></tbody></table></div>

<div class="section-h"><h2>Add a role</h2></div>
<?php if ($u['status'] !== 'active'): ?><div class="pflash info">You can add roles once your parent or guardian has approved your account.</div><?php endif; ?>
<div class="pgrid two">
  <form method="post" action="/my/roles" class="pcard pform wide" id="join-branch"><?= csrf_field() ?><input type="hidden" name="role" value="member"><h3>Join a branch</h3><p class="muted">The branch executive approves members. They will see your name and card number, never your phone number.</p>
    <label>Branch<select name="branch" required><option value="">Choose…</option><?= $opt($branches) ?></select></label>
    <label>Anything the branch should know? <small>Optional</small><input name="detail" maxlength="300" placeholder="e.g. I was a member before 2020"></label>
    <button class="btn">Ask to join</button><p class="muted">Branch not listed? <a href="/branches/register">Register your branch</a>.</p></form>
  <?php if (!$u['is_minor']): ?>
  <form method="post" action="/my/roles" class="pcard pform wide" id="role-branch_exec"><?= csrf_field() ?><input type="hidden" name="role" value="branch_exec"><h3>I serve on a branch executive</h3><p class="muted">Our moderators confirm executive positions before you can manage a branch.</p>
    <label>Branch<select name="branch" required><option value="">Choose…</option><?= $opt($allBranches) ?></select></label>
    <label>Your position<input name="detail" maxlength="200" required placeholder="e.g. Secretary, elected March 2025"></label><button class="btn">Request access</button></form>
  <form method="post" action="/my/roles" class="pcard pform wide" id="role-business"><?= csrf_field() ?><input type="hidden" name="role" value="business"><h3>List my business</h3><p class="muted">Listings and quote requests are free. No payments go through the platform.</p>
    <label>Business name<input name="org" maxlength="120" required></label><label>What you do<input name="headline" maxlength="140" placeholder="e.g. Catering for branch events in Soweto"></label>
    <label>CIPC registration number <small>Optional. Registered businesses get a Verified badge once we check it on BizPortal.</small><input name="cipc" maxlength="20" placeholder="2024/123456/07"></label>
    <label>Anything else<input name="detail" maxlength="300"></label><button class="btn">Submit business</button></form>
  <form method="post" action="/my/roles" class="pcard pform wide" id="role-partner"><?= csrf_field() ?><input type="hidden" name="role" value="partner"><h3>Partner with us</h3><p class="muted">Sponsors, funders, government and NGOs. Our founders approve partners personally.</p>
    <label>Organisation<input name="org" maxlength="120" required></label><label>Website<input name="website_url" maxlength="200" placeholder="https://"></label>
    <label>What would you like to do with supporters?<textarea name="detail" rows="3" maxlength="600"></textarea></label><button class="btn">Send partner request</button></form>
  <form method="post" action="/my/roles" class="pcard pform wide" id="role-legend"><?= csrf_field() ?><input type="hidden" name="role" value="legend"><h3>I am a legend, or represent one</h3><p class="muted">Football Connection manages legend profiles on the legend’s behalf. Nothing is published until the legend or family approves the text.</p>
    <label>Who are you, and which legend?<textarea name="detail" rows="3" maxlength="600" required placeholder="e.g. I am the son of … and look after his affairs"></textarea></label><button class="btn">Contact the legends desk</button></form>
  <?php endif; ?>
</div>
<?php if ($want && $want !== 'supporter' && $want !== 'member'): ?><p class="muted u-mt14">You chose <b><?= h(ROLE_LABELS[$want] ?? $want) ?></b> when you joined. <a href="#role-<?= h($want) ?>">Go to that form</a>.</p><?php endif; ?>
</div></div>
