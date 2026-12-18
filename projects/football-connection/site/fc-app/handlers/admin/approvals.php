<?php
/* Approvals (decision Q7): moderators approve branch executives and businesses; only the owner
   approves partners and legends. Member requests appear here only when a branch has no executive. */
declare(strict_types=1);

function admin_approvals_index(array $p): void {
  $u = current_user(); $owner = is_owner($u); $err = null;
  if (is_post()) {
    try {
      $r = one("SELECT r.*, u.email, u.name, b.name AS branch_name, b.status AS branch_status FROM roles r JOIN users u ON u.id = r.user_id LEFT JOIN branches b ON b.id = r.branch_id WHERE r.id = ? AND r.status = 'pending'", [post_int('rid')]);
      if (!$r) throw new RuntimeException('That request has already been decided.');
      if (in_array($r['role'], ['partner', 'legend'], true) && !$owner) throw new RuntimeException('Only the owner approves partners and legends.');
      if ($r['role'] === 'member' && val("SELECT 1 FROM roles WHERE branch_id = ? AND role = 'branch_exec' AND status = 'approved'", [$r['branch_id']])) throw new RuntimeException('This branch has an executive now. They decide member requests.');
      $ok = post('decision', 10) === 'approve'; $note = post('note', 300);
      update('roles', (int)$r['id'], ['status' => $ok ? 'approved' : 'rejected', 'decided_by' => $u['email'], 'decided_at' => now(), 'decision_note' => $note]);
      if ($r['profile_id'] && $r['role'] !== 'legend') {
        $pf = ['status' => $ok ? 'published' : 'hidden'];
        // Verified badge only after a BizPortal (CIPC) check (decision Q12).
        if ($ok && $r['role'] === 'business' && !empty($_POST['verify_cipc'])) $pf['verified'] = 1;
        update('profiles', (int)$r['profile_id'], $pf);
      }
      if ($ok && $r['role'] === 'branch_exec' && $r['branch_status'] === 'pending' && !empty($_POST['activate_branch'])) update('branches', (int)$r['branch_id'], ['status' => 'active']);
      // A legend's representative is linked to the FC-managed profile; publishing stays a separate, recorded step.
      if ($ok && $r['role'] === 'legend' && ($lp = post_int('legend_profile'))) update('roles', (int)$r['id'], ['profile_id' => $lp]);
      $label = ROLE_LABELS[$r['role']] . ($r['branch_name'] ? ' · ' . $r['branch_name'] : '');
      send_mail($r['email'], $ok ? 'Approved: ' . $label : 'Update on your request: ' . $label, $ok
        ? "Sawubona " . first_name($r['name']) . ",\n\nYour " . $label . " role on Football Connection is approved." . ($note ? "\n\n" . $note : '') . "\n\n" . url('my')
        : "Sawubona " . first_name($r['name']) . ",\n\nWe could not approve your " . $label . " request at this stage." . ($note ? "\n\nReason: " . $note : '') . "\n\nQuestions: " . OWNER_EMAIL);
      log_event($ok ? 'role.approved' : 'role.rejected', $r['email'] . ' · ' . $label);
      flash(($ok ? 'Approved: ' : 'Declined: ') . $r['name'] . ' · ' . $label); redirect('/admin/approvals');
    } catch (RuntimeException $e) { $err = $e->getMessage(); }
  }
  $rows = all("SELECT r.*, u.email, u.name, u.city, u.phone, u.created AS joined, b.name AS branch_name, b.status AS branch_status, p.display_name AS org, p.cipc, p.website, p.headline
    FROM roles r JOIN users u ON u.id = r.user_id LEFT JOIN branches b ON b.id = r.branch_id LEFT JOIN profiles p ON p.id = r.profile_id
    WHERE r.status = 'pending' AND (r.role IN ('branch_exec','business','partner','legend') OR (r.role = 'member' AND NOT EXISTS (SELECT 1 FROM roles e WHERE e.branch_id = r.branch_id AND e.role = 'branch_exec' AND e.status = 'approved')))
    ORDER BY CASE r.role WHEN 'partner' THEN 0 WHEN 'legend' THEN 1 WHEN 'branch_exec' THEN 2 WHEN 'business' THEN 3 ELSE 4 END, r.created");
  $legends = all("SELECT id, display_name FROM profiles WHERE type = 'legend' ORDER BY display_name");
  admin_render('approvals', compact('rows', 'legends', 'owner', 'err'), 'Approvals');
}
