<?php
/* Branches (theme: the pitch). Public directory of verified branches, a branch page that shows
   members-only notices only to members, and branch registration. Branches never handle money. */
declare(strict_types=1);

const RESERVED_SLUGS = ['register', 'quote', 'new', 'edit', 'admin', 'my', 'api'];

function branch_opts(array $extra = []): array { return $extra + ['theme' => 'branches']; }

function branches_index(array $p): void {
  $qs = getq('q', 80); $region = getq('region', 60);
  $where = "b.status = 'active'"; $params = [];
  if ($qs !== '') { $where .= ' AND (b.name LIKE ? OR b.city LIKE ? OR b.region LIKE ?)'; array_push($params, "%$qs%", "%$qs%", "%$qs%"); }
  if ($region !== '') { $where .= ' AND b.region = ?'; $params[] = $region; }
  $rows = all("SELECT b.*, (SELECT COUNT(*) FROM roles r WHERE r.branch_id = b.id AND r.role IN ('member','branch_exec') AND r.status = 'approved') AS n FROM branches b WHERE $where ORDER BY b.name", $params);
  $regions = array_column(all("SELECT DISTINCT region FROM branches WHERE status = 'active' AND region <> '' ORDER BY region"), 'region');
  render('branches/index', compact('rows', 'qs', 'region', 'regions'), branch_opts(['title' => 'Branches', 'desc' => 'Find your supporters branch: where it meets, when, and how to join. Verified branches on Football Connection.']));
}

function branches_register(array $p): void {
  $u = current_user(); $err = null; $v = [];
  if (is_post()) {
    require_once APP_DIR . '/handlers/my.php';
    $v = $_POST;
    $err = attempt(function () use ($u) {
      if (!$u || $u['status'] !== 'active' || $u['is_minor']) fail('Sign in with an active adult account to register a branch.');
      $name = post('name', 120); if (mb_strlen($name) < 3) fail('Enter the branch name.');
      if (val('SELECT 1 FROM branches WHERE lower(name) = lower(?)', [$name])) fail('A branch with that name is already listed or waiting for verification.');
      $pos = post('position', 120); if ($pos === '') fail('Tell us your position on the branch executive.');
      $region = in_array(post('region', 80), REGIONS, true) ? post('region', 80) : '';
      $slug = unique_slug('branches', in_array(slugify($name), RESERVED_SLUGS, true) ? $name . ' branch' : $name);
      $bid = insert('branches', ['name' => $name, 'slug' => $slug, 'club' => post('club', 80) ?: 'Orlando Pirates', 'region' => $region, 'city' => post('city', 80), 'meeting_place' => post('meeting_place', 160), 'meeting_time' => post('meeting_time', 120), 'about' => post('about', 800), 'status' => 'pending', 'created_by' => $u['id'], 'created' => now()]);
      insert('roles', ['user_id' => $u['id'], 'role' => 'branch_exec', 'branch_id' => $bid, 'detail' => $pos . ' · about ' . post('members', 20) . ' members', 'created' => now()]);
      notify_staff('New branch to verify: ' . $name, $u['name'] . ' (' . $u['email'] . ', ' . $pos . ") registered a branch.\n\nVerify with the branch leadership, then approve: " . url('admin/branches/' . $bid), 'moderator');
      log_event('branch.registered', $name);
      flash('Thank you. We will verify the branch with its leadership before it is listed. You can see its status under My roles.');
      redirect('/my/roles');
    });
  }
  render('branches/register', ['u' => $u, 'err' => $err, 'v' => $v], branch_opts(['title' => 'Register a branch', 'desc' => 'Register your supporters branch on Football Connection. We verify every branch with its leadership before listing it.']));
}

function branches_show(array $p): void {
  $b = one("SELECT * FROM branches WHERE slug = ? AND status = 'active'", [$p['slug']]);
  if (!$b) abort(404);
  $bid = (int)$b['id'];
  $u = current_user();
  $isExec = $u && has_role($u, 'branch_exec', $bid);
  $isMember = $u && ($isExec || has_role($u, 'member', $bid));
  $pending = $u && val("SELECT 1 FROM roles WHERE user_id = ? AND branch_id = ? AND role = 'member' AND status = 'pending'", [$u['id'], $bid]);
  $err = null;
  if (is_post()) {
    $act = post('act', 10);
    if (!$u) { $_SESSION['after'] = '/branches/' . $b['slug']; flash('Please sign in first.', 'info'); redirect('/sign-in'); }
    if ($act === 'join') {
      if ($u['status'] !== 'active') $err = 'Your account needs guardian approval before you can join a branch.';
      elseif (!$isMember && !$pending) {
        insert('roles', ['user_id' => $u['id'], 'role' => 'member', 'branch_id' => $bid, 'created' => now()]);
        $execs = branch_exec_emails($bid);
        foreach ($execs as $e) send_mail($e, 'New member request: ' . $b['name'], $u['name'] . " asked to join.\n\nReview: " . url('my/branch/' . $bid));
        if (!$execs) notify_staff('Member request (no branch executive yet): ' . $b['name'], $u['name'] . "\n" . url('admin/approvals'), 'moderator');
        log_event('role.requested', 'member: ' . $b['name']);
        flash($execs ? 'Request sent to the branch executive.' : 'Request sent. Our team will confirm you, as this branch has no executive on the platform yet.');
        redirect('/branches/' . $b['slug']);
      }
    } elseif ($act === 'contact') {
      $msg = post('message', 1500);
      if ($u['status'] !== 'active') $err = 'Your account must be active to send messages.';
      elseif (mb_strlen($msg) < 5) $err = 'Write your message.';
      elseif (!rate_ok('contact:' . $u['id'], 5, 60)) $err = 'Please wait a while before sending more messages.';
      else {
        // The member's email goes to the executive as Reply-To. The executive's address stays private until they reply.
        foreach (branch_exec_emails($bid) ?: staff_emails('moderator') as $e) send_mail($e, 'Message for ' . $b['name'] . ' from ' . $u['name'], $msg . "\n\nReply to this email to answer " . first_name($u['name']) . ' directly.', $u['email']);
        log_event('branch.contacted', $b['name']); flash('Message sent. The branch will reply to your email.'); redirect('/branches/' . $b['slug']);
      }
    }
  }
  $posts = all('SELECT * FROM branch_posts WHERE branch_id = ? ' . ($isMember ? '' : 'AND members_only = 0 ') . "ORDER BY CASE WHEN kind = 'event' AND event_date >= ? THEN 0 ELSE 1 END, event_date, created DESC LIMIT 20", [$bid, today()]);
  $n = (int)val("SELECT COUNT(*) FROM roles WHERE branch_id = ? AND role IN ('member','branch_exec') AND status = 'approved'", [$bid]);
  $hasExec = (bool)branch_exec_emails($bid);
  $pins = pins_for('branch', (int)$b['id']);
  render('branches/show', compact('b', 'u', 'isExec', 'isMember', 'pending', 'posts', 'n', 'err', 'hasExec', 'pins'), branch_opts(['title' => $b['name'], 'desc' => $b['name'] . ' supporters branch' . ($b['city'] ? ' in ' . $b['city'] : '') . '. ' . excerpt($b['about'], 120)]));
}
