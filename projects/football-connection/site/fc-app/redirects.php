<?php
/* Old addresses from v4 and v5, redirected permanently (301) to their new homes.
   Emailed links (confirm, reset, guardian approval) and printed membership-card QR codes keep working. */
$qs = fn(array $keep) => fn(array $q) => ($s = http_build_query(array_intersect_key($q, array_flip($keep)))) !== '' ? '?' . $s : '';
$slug = fn(string $base, string $key) => fn(array $q) => $base . (preg_match('/^[A-Za-z0-9_-]+$/', (string)($q[$key] ?? '')) ? '/' . $q[$key] : '');
return [
  '/index.html' => '/', '/index.php' => '/',
  '/platform.html' => '/platform', '/supporters.html' => '/supporters', '/branches.html' => '/branches',
  '/businesses.html' => '/marketplace', '/legends.html' => '/legends', '/partners.html' => '/partners',
  '/heritage.html' => '/heritage', '/programmes.html' => '/programmes', '/events.html' => '/events',
  '/gallery.html' => '/gallery', '/contact.html' => '/contact', '/privacy.html' => '/privacy',
  '/join.html' => '/join', '/thanks.html' => '/thank-you', '/404.html' => '/',
  '/case-study-anoda-mirakle.html' => '/initiatives/anoda-mirakle',
  '/send.php' => '/contact',
  // v5.0 portal
  '/portal' => '/join', '/portal/index.php' => '/join',
  '/portal/register.php' => '/join', '/portal/login.php' => '/sign-in', '/portal/logout.php' => '/sign-in',
  '/portal/check-email.php' => '/check-email', '/portal/forgot.php' => '/forgot-password',
  '/portal/verify.php' => fn(array $q) => '/verify' . $qs(['t', 'u'])($q),
  '/portal/reset.php' => fn(array $q) => '/reset-password' . $qs(['t'])($q),
  '/portal/dashboard.php' => '/my', '/portal/profile.php' => '/my/profile', '/portal/roles.php' => '/my/roles',
  '/portal/card.php' => '/my/card', '/portal/privacy.php' => '/my/data', '/portal/export.php' => '/my/data/export',
  '/portal/rights.php' => '/my/rights', '/portal/business.php' => '/my/business',
  '/portal/post-opportunity.php' => '/my/opportunities', '/portal/partner.php' => '/my/partner',
  '/portal/branch-manage.php' => fn(array $q) => isset($q['b']) && ctype_digit((string)$q['b']) ? '/my/branch/' . $q['b'] : '/my',
  '/portal/member.php' => fn(array $q) => preg_match('/^FC-[A-Fa-f0-9]{6}$/', (string)($q['c'] ?? '')) ? '/card/' . strtoupper($q['c']) : '/',
  '/portal/branches.php' => '/branches', '/portal/branch.php' => $slug('/branches', 'b'),
  '/portal/marketplace.php' => '/marketplace', '/portal/opportunities.php' => '/opportunities',
  '/portal/directory.php' => '/directory', '/portal/p.php' => $slug('/people', 's'),
  '/portal/memorial.php' => '/memorial', '/portal/m.php' => $slug('/memorial', 's'),
  '/portal/api/remembrance.php' => '/api/remembrance',
  // v5.0 management
  '/login' => '/sign-in', '/register' => '/join', '/signup' => '/join', '/logout' => '/sign-in',
  '/admin/index.php' => '/admin', '/admin/login.php' => '/sign-in', '/admin/setup.php' => '/admin/setup',
  '/admin/approvals.php' => '/admin/approvals', '/admin/users.php' => '/admin/members', '/admin/branches.php' => '/admin/branches',
  '/admin/legends.php' => '/admin/legends', '/admin/memorial.php' => '/admin/memorial', '/admin/moderation.php' => '/admin/moderation',
  '/admin/rights.php' => '/admin/rights', '/admin/badges.php' => '/admin/badges', '/admin/videos.php' => '/admin/videos',
  '/admin/notice.php' => '/admin/notice', '/admin/team.php' => '/admin/team', '/admin/activity.php' => '/admin/activity',
  '/admin/account.php' => '/my/data',
];
