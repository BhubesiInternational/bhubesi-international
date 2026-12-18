<section class="page-hero facet"><div class="wrap"><p class="crumbs"><a href="/branches">Branches</a> / Register</p><h1>Register your <span>branch</span></h1><p class="lede">We verify every branch with its authorised representatives before listing it, so supporters can trust who speaks for it.</p></div></section>
<section class="sect"><div class="wrap">
<div class="split2">
<div>
<?= err_box($err) ?>
<?php if (!$u): ?>
  <div class="box"><h2>Sign in first</h2><p>We need to know who to contact to verify the branch. Joining is free.</p><div class="pactions"><a class="btn" href="/sign-in">Sign in</a><a class="btn ghost" href="/join?role=branch_exec">Join free</a></div></div>
<?php elseif ($u['is_minor'] || $u['status'] !== 'active'): ?>
  <div class="box"><p>Only active adult members can register a branch.</p></div>
<?php else: ?>
<form method="post" action="/branches/register" class="pform wide"><?= csrf_field() ?>
  <div class="row2"><label>Branch name<input name="name" required maxlength="120" placeholder="e.g. Tshepisong Branch" value="<?= h($v['name'] ?? '') ?>"></label><label>Club<input name="club" maxlength="80" value="<?= h($v['club'] ?? 'Orlando Pirates') ?>"></label></div>
  <div class="row2"><label>Region<select name="region"><option value="">Choose…</option><?php foreach (REGIONS as $r): ?><option<?= sel($r, $v['region'] ?? '') ?>><?= h($r) ?></option><?php endforeach; ?></select></label><label>Area<input name="city" maxlength="80" placeholder="e.g. Tshepisong" value="<?= h($v['city'] ?? '') ?>"></label></div>
  <div class="row2"><label>Where you meet<input name="meeting_place" maxlength="160" value="<?= h($v['meeting_place'] ?? '') ?>"></label><label>When you meet<input name="meeting_time" maxlength="120" placeholder="e.g. Every second Sunday, 14:00" value="<?= h($v['meeting_time'] ?? '') ?>"></label></div>
  <div class="row2"><label>Your position on the executive<input name="position" required maxlength="120" value="<?= h($v['position'] ?? '') ?>"></label><label>Roughly how many members?<input name="members" maxlength="20" value="<?= h($v['members'] ?? '') ?>"></label></div>
  <label>About the branch<textarea name="about" rows="4" maxlength="800"><?= h($v['about'] ?? '') ?></textarea></label>
  <button class="btn">Register branch</button>
</form>
<?php endif; ?>
</div>
<aside class="aside"><div class="box"><h3>What happens next</h3><ol class="steps"><li><b>We check</b><span>A moderator contacts the branch leadership.</span></li><li><b>It goes live</b><span>Your branch appears in the directory.</span></li><li><b>You manage it</b><span>Approve members, post notices and events.</span></li></ol></div>
<div class="box"><h3>No money</h3><p class="muted">Branches keep running their own finances. Nothing on the platform collects or holds branch money.</p></div></aside>
</div>
</div></section>
