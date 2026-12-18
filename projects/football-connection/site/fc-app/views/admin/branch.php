<p class="crumbs"><a href="/admin/branches">Branches</a> / <?= h($b['name'] ?: 'New') ?></p><h1><?= h($b['name'] ?: 'New branch') ?></h1>
<?= $err ? '<div class="flash bad">' . h($err) . '</div>' : '' ?>
<div class="split">
<form method="post" class="card form"><?= csrf_field() ?><input type="hidden" name="act" value="save">
  <div class="grid2">
    <label class="full">Name<input name="name" required maxlength="120" value="<?= h($b['name']) ?>"></label>
    <label>Club<input name="club" maxlength="80" value="<?= h($b['club']) ?>"></label>
    <label>Region<input name="region" maxlength="80" value="<?= h($b['region']) ?>"></label>
    <label>Area<input name="city" maxlength="80" value="<?= h($b['city']) ?>"></label>
    <label>Status<select name="status"><?php foreach (BRANCH_STATUSES as $k => $l): ?><option value="<?= $k ?>"<?= sel($k, $b['status']) ?>><?= h($l) ?></option><?php endforeach; ?></select></label>
    <label>Where they meet<input name="meeting_place" maxlength="160" value="<?= h($b['meeting_place']) ?>"></label>
    <label>When<input name="meeting_time" maxlength="120" value="<?= h($b['meeting_time']) ?>"></label>
    <label class="full">About<textarea name="about" rows="3" maxlength="800"><?= h($b['about']) ?></textarea></label>
  </div>
  <div class="row"><button class="btn">Save branch</button><?php if ($b['slug'] && $b['status'] === 'active'): ?><a class="btn ghost" href="/branches/<?= h($b['slug']) ?>" target="_blank" rel="noopener">View public page</a><?php endif; ?></div>
</form>
<?php if ($b['id']): ?>
<div class="card"><h2>Executives</h2><p class="fine"><?= $members ?> approved members. Executives see members’ names and card numbers only.</p>
  <div class="table"><table><tbody>
  <?php foreach ($execs as $e): ?><tr><td><?= h($e['name']) ?><br><small><?= h($e['email']) ?></small></td><td><?= h($e['detail']) ?></td><td><?= badge($e['status']) ?></td><td><?= $e['status'] === 'approved' ? action_btn('end_exec', 'End access', ['rid' => $e['id']], 'small ghost', 'End this executive’s access?') : '<a href="/admin/approvals">Decide</a>' ?></td></tr><?php endforeach; ?>
  <?php if (!$execs): ?><tr><td>No executive yet. Moderators approve this branch’s members in Approvals.</td></tr><?php endif; ?>
  </tbody></table></div>
  <form method="post" class="form mt12"><?= csrf_field() ?><input type="hidden" name="act" value="appoint">
    <div class="grid2"><label>Member’s email<input type="email" name="email" required></label><label>Position<input name="position" maxlength="120" placeholder="e.g. Chairperson"></label></div>
    <button class="btn small">Confirm as executive</button></form>
</div>
<?php endif; ?>
</div>
