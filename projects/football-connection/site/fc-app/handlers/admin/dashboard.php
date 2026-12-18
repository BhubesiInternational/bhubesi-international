<?php
declare(strict_types=1);

function admin_dashboard_index(array $p): void {
  $u = current_user(); $c = admin_counts();
  $n = fn(string $sql, array $a = []) => (int)val($sql, $a);
  $tiles = [];
  if (can_open($u, ['moderator'])) {
    $tiles[] = ['/admin/approvals', $c['/admin/approvals'], 'Approvals waiting', 'Branch executives, businesses, partners and legends'];
    $tiles[] = ['/admin/branches', $c['/admin/branches'], 'Branches to verify', 'Registered by supporters'];
    $tiles[] = ['/admin/memorial', $c['/admin/memorial'], 'Memorial items', 'Nominations and messages for the committee'];
    $tiles[] = ['/admin/rights', $c['/admin/rights'], 'Rights requests', 'Footage, images and music'];
    if ($c['/admin/members']) $tiles[] = ['/admin/members?f=delete', $c['/admin/members'], 'Deletion requests', 'Complete within 30 days (POPIA)'];
  }
  $tiles[] = ['/admin/enquiries', $c['/admin/enquiries'], 'New enquiries', 'Website forms and requests'];
  if (can_open($u, ['editor'])) {
    $tiles[] = ['/admin/legends', $n("SELECT COUNT(*) FROM profiles WHERE type = 'legend' AND status = 'draft'"), 'Legend drafts', 'Need the legend or family to approve the text'];
    $vids = playable_videos();
    $tiles[] = ['/admin/videos', count($vids), 'Videos playing', $n('SELECT COUNT(*) FROM videos') - count($vids) . ' waiting for a file or link'];
  }
  $stats = [
    'Active members' => $n("SELECT COUNT(*) FROM users WHERE status = 'active'"),
    'Joined this month' => $n('SELECT COUNT(*) FROM users WHERE created >= ?', [date('Y-m-01')]),
    'Under-18 members' => $n("SELECT COUNT(*) FROM users WHERE is_minor = 1 AND status IN ('active','guardian_pending')"),
    'Awaiting guardian' => $n("SELECT COUNT(*) FROM users WHERE status = 'guardian_pending'"),
    'Verified branches' => $n("SELECT COUNT(*) FROM branches WHERE status = 'active'"),
    'Branch memberships' => $n("SELECT COUNT(*) FROM roles WHERE role = 'member' AND status = 'approved'"),
    'Businesses' => $n("SELECT COUNT(*) FROM profiles WHERE type = 'business' AND status = 'published'"),
    'Quote requests' => $n('SELECT COUNT(*) FROM quotes'),
    'Published legends' => $n("SELECT COUNT(*) FROM profiles WHERE type = 'legend' AND status = 'published'"),
    'Memorial tributes' => $n("SELECT COUNT(*) FROM memorials WHERE status = 'approved'"),
  ];
  $first = (trim((string)$u['name']) !== '' && !str_starts_with(trim($u['name']), 'Football Connection')) ? ', ' . first_name($u['name']) : '';
  admin_render('dashboard', compact('tiles', 'stats', 'first'), 'Dashboard');
}
