<?php
/* My space navigation: built from the member's approved roles, so people only see tools they can use. */
$links = ['/my' => 'Overview', '/my/profile' => 'Profile', '/my/roles' => 'Roles', '/my/card' => 'Card'];
foreach (exec_branch_ids($u) as $bid) $links['/my/branch/' . $bid] = 'My branch' . (count(exec_branch_ids($u)) > 1 ? ' · ' . excerpt((string)val('SELECT name FROM branches WHERE id = ?', [$bid]), 18) : '');
if (has_role($u, 'business')) $links['/my/business'] = 'My business';
if (has_role($u, 'business') || has_role($u, 'partner')) $links['/my/opportunities'] = 'Opportunities';
if (has_role($u, 'partner')) $links['/my/partner'] = 'Partner view';
$links['/my/rights'] = 'Rights';
$links['/my/data'] = 'My data';
$p = path();
?>
<div class="psub"><div class="wrap"><nav aria-label="My space">
<?php foreach ($links as $href => $label): ?><a href="<?= h($href) ?>"<?= $p === $href ? ' aria-current="page"' : '' ?>><?= h($label) ?></a><?php endforeach; ?>
<?php if (is_staff($u)): ?><a href="/admin" class="to-admin">Management</a><?php endif; ?>
</nav><form method="post" action="/sign-out"><?= csrf_field() ?><button class="linkbtn">Sign out</button></form></div></div>
<?php if ($u['status'] === 'guardian_pending'): ?><div class="pnote warn"><div class="wrap">Your account is limited until your parent or guardian approves it. We emailed them a link. <a href="/my/data#guardian">Resend or update their email</a>.</div></div><?php endif; ?>
