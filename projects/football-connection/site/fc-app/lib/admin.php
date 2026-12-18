<?php
/* Football Connection · management system helpers. Loaded only by admin handlers.
   Team roles: owner (everything), moderator (people, approvals, memorial committee, moderation,
   rights, badges), editor (website content, legend profiles, videos, notice). */
declare(strict_types=1);

const ADMIN_PAGES = [
  '/admin'            => ['Dashboard', ['editor', 'moderator']],
  '/admin/approvals'  => ['Approvals', ['moderator']],
  '/admin/enquiries'  => ['Enquiries', ['editor', 'moderator']],
  '/admin/members'    => ['Members', ['moderator']],
  '/admin/branches'   => ['Branches', ['moderator']],
  '/admin/legends'    => ['Legends', ['editor']],
  '/admin/memorial'   => ['Memorial', ['moderator']],
  '/admin/moderation' => ['Moderation', ['moderator']],
  '/admin/rights'     => ['Rights', ['moderator']],
  '/admin/badges'     => ['Badges', ['moderator']],
  '/admin/videos'     => ['Videos', ['editor']],
  '/admin/updates'    => ['Updates', ['editor']],
  '/admin/notice'     => ['Notice', ['editor']],
  '/admin/team'       => ['Team', []],
  '/admin/activity'   => ['Activity', []],
];
function can_open(array $u, array $roles): bool { return is_owner($u) || ($roles && is_staff($u, ...$roles)); }
function admin_counts(): array {
  static $c = null; if ($c !== null) return $c;
  return $c = [
    '/admin/approvals' => (int)val("SELECT COUNT(*) FROM roles WHERE status = 'pending' AND role IN ('branch_exec','business','partner','legend')") + (int)val("SELECT COUNT(*) FROM roles r WHERE r.status = 'pending' AND r.role = 'member' AND NOT EXISTS (SELECT 1 FROM roles e WHERE e.branch_id = r.branch_id AND e.role = 'branch_exec' AND e.status = 'approved')"),
    '/admin/enquiries' => (int)val("SELECT COUNT(*) FROM enquiries WHERE status = 'new'"),
    '/admin/branches'  => (int)val("SELECT COUNT(*) FROM branches WHERE status = 'pending'"),
    '/admin/memorial'  => (int)val("SELECT COUNT(*) FROM memorials WHERE status = 'nominated'") + (int)val("SELECT COUNT(*) FROM memorial_messages WHERE status = 'pending'"),
    '/admin/rights'    => (int)val("SELECT COUNT(*) FROM rights WHERE status IN ('submitted','in_review')"),
    '/admin/members'   => (int)val("SELECT COUNT(*) FROM users WHERE delete_requested_at <> '' AND status <> 'removed'"),
  ];
}
/* One-button POST form: action_btn('approve', 'Approve', ['id' => 4]) */
function action_btn(string $act, string $label, array $hidden = [], string $cls = 'small ghost', string $confirm = ''): string {
  $s = '<form method="post" class="inl"' . ($confirm ? ' data-confirm="' . h($confirm) . '"' : '') . '>' . csrf_field() . '<input type="hidden" name="act" value="' . h($act) . '">';
  foreach ($hidden as $k => $v) $s .= '<input type="hidden" name="' . h($k) . '" value="' . h((string)$v) . '">';
  return $s . '<button class="btn ' . h($cls) . '">' . h($label) . '</button></form>';
}
function badge(string $s): string {
  $m = ['approved' => 'ok', 'active' => 'ok', 'published' => 'ok', 'cleared' => 'ok', 'open' => 'ok', 'closed' => '', 'new' => 'warn', 'pending' => 'warn', 'submitted' => 'warn', 'in_review' => 'warn', 'nominated' => 'warn', 'unverified' => 'warn', 'guardian_pending' => 'warn', 'invited' => 'warn', 'rejected' => 'red', 'declined' => 'red', 'suspended' => 'red', 'removed' => 'red', 'missing' => 'red'];
  return '<em class="b ' . ($m[$s] ?? '') . '">' . h(ucfirst(str_replace('_', ' ', $s))) . '</em>';
}
function admin_render(string $view, array $data = [], string $title = 'Management'): void { render('admin/' . $view, $data, ['title' => $title, 'layout' => 'admin', 'noindex' => true]); }
/* Who decided, and when: stamped on every approval for the audit trail. */
function decided_by(array $u): string { return ($u['name'] ?: $u['email']) . ' · ' . now(); }
