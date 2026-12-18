<?php
/* Branches: verify with the branch leadership before listing; appoint or end executives.
   Branches handle no money on the platform (decision Q14). */
declare(strict_types=1);

const BRANCH_STATUSES = ['pending' => 'Waiting for verification (hidden)', 'active' => 'Verified and listed', 'inactive' => 'Inactive (hidden)'];

function admin_branches_index(array $p): void {
  if (getq('new', 2) === '1') { admin_branch_form(null); return; }
  $rows = all("SELECT b.*, (SELECT COUNT(*) FROM roles r WHERE r.branch_id = b.id AND r.role = 'member' AND r.status = 'approved') AS members,
    (SELECT COUNT(*) FROM roles r WHERE r.branch_id = b.id AND r.role = 'branch_exec' AND r.status = 'approved') AS execs FROM branches b ORDER BY b.status = 'pending' DESC, b.name");
  admin_render('branches', compact('rows'), 'Branches');
}

function admin_branches_show(array $p): void {
  $b = one('SELECT * FROM branches WHERE id = ?', [(int)$p['id']]); if (!$b) abort(404);
  admin_branch_form($b);
}

function admin_branch_form(?array $b): void {
  $u = current_user(); $err = null;
  if (is_post()) {
    try {
      $act = post('act', 20);
      if ($act === 'save') {
        $name = post('name', 120); if ($name === '') throw new RuntimeException('Enter the branch name.');
        $st = post('status', 10); if (!isset(BRANCH_STATUSES[$st])) $st = 'pending';
        $row = ['name' => $name, 'club' => post('club', 80), 'region' => post('region', 80), 'city' => post('city', 80), 'meeting_place' => post('meeting_place', 160), 'meeting_time' => post('meeting_time', 120), 'about' => post('about', 800), 'status' => $st];
        if ($b) update('branches', (int)$b['id'], $row);
        else { $row += ['slug' => unique_slug('branches', $name), 'created_by' => $u['id'], 'created' => now()]; $b = ['id' => insert('branches', $row)]; }
        log_event('branch.saved', $name . ' · ' . $st); flash('Branch saved.'); redirect('/admin/branches/' . $b['id']);
      }
      if (!$b) throw new RuntimeException('Save the branch first.');
      $bid = (int)$b['id'];
      if ($act === 'appoint') {
        $x = user_by_email(norm_email(post('email', 200)));
        if (!$x || $x['status'] !== 'active' || $x['is_minor']) throw new RuntimeException('That email does not belong to an active adult member. Ask them to create an account first.');
        $existing = one("SELECT id FROM roles WHERE user_id = ? AND branch_id = ? AND role = 'branch_exec'", [$x['id'], $bid]);
        if ($existing) update('roles', (int)$existing['id'], ['status' => 'approved', 'decided_by' => $u['email'], 'decided_at' => now(), 'detail' => post('position', 120)]);
        else insert('roles', ['user_id' => $x['id'], 'role' => 'branch_exec', 'branch_id' => $bid, 'status' => 'approved', 'detail' => post('position', 120), 'decided_by' => $u['email'], 'decided_at' => now(), 'created' => now()]);
        send_mail($x['email'], 'You now help run ' . $b['name'] . ' on Football Connection', "Sawubona " . first_name($x['name']) . ",\n\nYou have been confirmed as a branch executive of " . $b['name'] . ". Approve members and post notices here: " . url('my/branch/' . $bid));
        log_event('branch.exec_appointed', $x['email'] . ' · ' . $b['name']); flash('Executive confirmed.');
      } elseif ($act === 'end_exec') {
        q("UPDATE roles SET status = 'ended', decided_by = ?, decided_at = ? WHERE id = ? AND branch_id = ? AND role = 'branch_exec'", [$u['email'], now(), post_int('rid'), $bid]);
        log_event('branch.exec_ended', $b['name']); flash('Executive access ended.');
      }
      redirect('/admin/branches/' . $bid);
    } catch (RuntimeException $e) { $err = $e->getMessage(); }
  }
  $b = $b ?: ['id' => 0, 'name' => '', 'club' => 'Orlando Pirates', 'region' => '', 'city' => '', 'meeting_place' => '', 'meeting_time' => '', 'about' => '', 'status' => 'pending', 'slug' => ''];
  $execs = $b['id'] ? all("SELECT r.id, r.status, r.detail, u.name, u.email FROM roles r JOIN users u ON u.id = r.user_id WHERE r.branch_id = ? AND r.role = 'branch_exec' AND r.status IN ('approved','pending')", [$b['id']]) : [];
  $members = $b['id'] ? (int)val("SELECT COUNT(*) FROM roles WHERE branch_id = ? AND role = 'member' AND status = 'approved'", [$b['id']]) : 0;
  admin_render('branch', compact('b', 'execs', 'members', 'err'), $b['name'] ?: 'New branch');
}
