<?php
/* Football Connection · every address on the site, and who may open it.
   [methods, path, handler, guard]
   handler "file.function" lives in handlers/file.php as file_function().
   Guards (see lib/http.php): '' anyone · auth signed in · active fully active account ·
   staff:moderator / staff:editor team roles (the owner passes all) · owner.
   Finer rules (branch executive of THIS branch, owner of THIS business) are checked inside
   the handler, because they depend on the record being opened. */
return [
  // ---- The story: public presentation pages ----
  ['GET', '/', 'pages.home'],
  ['GET', '/platform', 'pages.platform'],
  ['GET', '/supporters', 'pages.supporters'],
  ['GET', '/heritage', 'pages.heritage'],
  ['GET', '/programmes', 'pages.programmes'],
  ['GET', '/events', 'pages.events'],
  ['GET', '/initiatives/anoda-mirakle', 'pages.anoda'],
  ['GET', '/gallery', 'gallery.index'],
  ['GET|POST', '/contact', 'pages.contact'],
  ['GET', '/privacy', 'pages.privacy'],
  ['GET', '/thank-you', 'pages.thanks'],
  ['GET', '/sitemap.xml', 'pages.sitemap'],

  // ---- Branches ----
  ['GET', '/branches', 'branches.index'],
  ['GET|POST', '/branches/register', 'branches.register'],
  ['GET|POST', '/branches/{slug}', 'branches.show'],

  // ---- Marketplace ----
  ['GET', '/marketplace', 'market.index'],
  ['POST', '/marketplace/quote', 'market.quote', 'active'],
  ['GET|POST', '/marketplace/{slug}', 'market.business'],

  // ---- Legends ----
  ['GET', '/legends', 'legends.index'],
  ['GET|POST', '/legends/{slug}', 'legends.show'],

  // ---- Partners ----
  ['GET|POST', '/partners', 'partners.index'],

  // ---- Memorial (quiet by design) ----
  ['GET|POST', '/memorial', 'memorial.index'],
  ['GET|POST', '/memorial/{slug}', 'memorial.show'],

  // ---- Community ----
  ['GET', '/updates', 'pages.updates'],
  ['GET', '/opportunities', 'people.opportunities'],
  ['GET', '/directory', 'people.directory'],
  ['GET|POST', '/people/{slug}', 'people.show'],
  ['GET', '/card/{code}', 'people.card_check'],

  // ---- Accounts ----
  ['GET|POST', '/join', 'auth.register'],
  ['GET|POST', '/sign-in', 'auth.login'],
  ['POST', '/sign-out', 'auth.logout'],
  ['GET|POST', '/check-email', 'auth.check_email'],
  ['GET|POST', '/verify', 'auth.verify'],
  ['GET|POST', '/forgot-password', 'auth.forgot'],
  ['GET|POST', '/reset-password', 'auth.reset'],

  // ---- My space: each member sees only their own things ----
  ['GET', '/my', 'my.dashboard', 'auth'],
  ['GET|POST', '/my/profile', 'my.profile', 'auth'],
  ['GET|POST', '/my/roles', 'my.roles', 'auth'],
  ['GET', '/my/card', 'my.card', 'auth'],
  ['GET|POST', '/my/data', 'my.data', 'auth'],
  ['GET', '/my/data/export', 'my.export', 'auth'],
  ['GET', '/my/files/{id}', 'my.file', 'auth'],
  ['GET|POST', '/my/rights', 'my.rights', 'active'],
  ['GET|POST', '/my/business', 'my.business', 'active'],
  ['GET|POST', '/my/opportunities', 'my.opportunities', 'active'],
  ['GET', '/my/partner', 'my.partner', 'active'],
  ['GET|POST', '/my/branch/{id}', 'my.branch', 'active'],

  // ---- Machine endpoints ----
  ['GET', '/api/remembrance', 'api.remembrance'],
  ['POST', '/api/enquiry', 'api.enquiry'],

  // ---- Management system ----
  ['GET|POST', '/admin/setup', 'admin/setup.index'],
  ['GET', '/admin', 'admin/dashboard.index', 'staff'],
  ['GET|POST', '/admin/approvals', 'admin/approvals.index', 'staff:moderator'],
  ['GET|POST', '/admin/enquiries', 'admin/enquiries.index', 'staff'],
  ['GET|POST', '/admin/enquiries/{id}', 'admin/enquiries.show', 'staff'],
  ['GET|POST', '/admin/members', 'admin/members.index', 'staff:moderator'],
  ['GET|POST', '/admin/members/{id}', 'admin/members.show', 'staff:moderator'],
  ['GET|POST', '/admin/branches', 'admin/branches.index', 'staff:moderator'],
  ['GET|POST', '/admin/branches/{id}', 'admin/branches.show', 'staff:moderator'],
  ['GET|POST', '/admin/legends', 'admin/legends.index', 'staff:editor'],
  ['GET|POST', '/admin/legends/{id}', 'admin/legends.show', 'staff:editor'],
  ['GET|POST', '/admin/memorial', 'admin/memorial.index', 'staff:moderator'],
  ['GET|POST', '/admin/memorial/{id}', 'admin/memorial.show', 'staff:moderator'],
  ['GET', '/admin/memorial/{id}/photo', 'admin/memorial.photo', 'staff:moderator'],
  ['GET|POST', '/admin/moderation', 'admin/moderation.index', 'staff:moderator'],
  ['GET|POST', '/admin/rights', 'admin/rights.index', 'staff:moderator'],
  ['GET|POST', '/admin/badges', 'admin/badges.index', 'staff:moderator'],
  ['GET|POST', '/admin/videos', 'admin/videos.index', 'staff:editor'],
  ['GET|POST', '/admin/videos/{id}', 'admin/videos.show', 'staff:editor'],
  ['GET|POST', '/admin/notice', 'admin/notice.index', 'staff:editor'],
  ['GET|POST', '/admin/updates', 'admin/updates.index', 'staff:editor'],
  ['GET|POST', '/admin/team', 'admin/team.index', 'owner'],
  ['GET', '/admin/activity', 'admin/activity.index', 'owner'],
];
