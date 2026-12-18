<?php
/* My space. Each member sees only their own records. Tools appear only for roles that have been
   approved (decision Q5 to Q8), and every write checks ownership again on the server, so a
   changed form field or address can never reach someone else's data. */
declare(strict_types=1);

function my_render(string $view, array $data, string $title, string $h1, string $lede = ''): void {
  render('my/' . $view, $data + ['h1' => $h1, 'lede' => $lede], ['title' => $title, 'noindex' => true, 'theme' => 'my']);
}
/* Runs a form action; a RuntimeException becomes a friendly message on the same page. */
function attempt(callable $fn): ?string { try { $fn(); return null; } catch (RuntimeException $e) { return $e->getMessage(); } }
function fail(string $msg): never { throw new RuntimeException($msg); }

function my_dashboard(array $p): void {
  $u = current_user();
  $roles = roles_of((int)$u['id']);
  $approved = array_values(array_filter($roles, fn($r) => $r['status'] === 'approved'));
  $pending = array_values(array_filter($roles, fn($r) => $r['status'] === 'pending'));
  $branchIds = member_branch_ids($u);
  $posts = $branchIds ? all('SELECT p.*, b.name AS branch_name, b.slug FROM branch_posts p JOIN branches b ON b.id = p.branch_id WHERE p.branch_id IN (' . in_list($branchIds) . ") ORDER BY CASE WHEN p.kind = 'event' AND p.event_date >= ? THEN 0 ELSE 1 END, p.created DESC LIMIT 8", [today()]) : [];
  $prof = profile_of((int)$u['id'], 'member');
  $quotes = has_role($u, 'business') ? (int)val("SELECT COUNT(*) FROM quotes q JOIN listings l ON l.id = q.listing_id JOIN profiles pr ON pr.id = l.profile_id WHERE pr.user_id = ? AND q.status = 'new'", [$u['id']]) : 0;
  $joinReq = 0; foreach (exec_branch_ids($u) as $b) $joinReq += (int)val("SELECT COUNT(*) FROM roles WHERE branch_id = ? AND role = 'member' AND status = 'pending'", [$b]);
  $tracks = journeys_for($u);
  $next = journey_next($tracks);
  $welcome = getq('welcome') === '1';
  my_render('dashboard', compact('u', 'roles', 'approved', 'pending', 'branchIds', 'posts', 'prof', 'quotes', 'joinReq', 'tracks', 'next', 'welcome'), 'My space', 'Sawubona, <span>' . h(first_name($u['name']) ?: 'supporter') . '</span>', 'More than just a fan. Here is everything connected to your account, and only yours.');
}

function my_profile(array $p): void {
  $u = current_user();
  $pr = profile_of((int)$u['id'], 'member');
  $err = null;
  if (is_post()) $err = attempt(function () use ($u, $pr) {
    $f = ['display_name' => post('display_name', 80) ?: $u['name'], 'headline' => post('headline', 140), 'bio' => post('bio', 1200), 'city' => post('city', 80), 'club' => post('club', 80), 'updated' => now()];
    $pub = !empty($_POST['publish']) && !$u['is_minor'] && $u['status'] === 'active';
    $f['status'] = $pub ? 'published' : 'hidden';
    $f['whatsapp_public'] = (!empty($_POST['show_wa']) && !$u['is_minor']) ? post('whatsapp', 20) : '';
    if (!empty($_POST['remove_photo']) && $pr) { drop_file($pr['avatar']); $f['avatar'] = ''; }
    if ($img = store_upload('photo', 'image', 'member-' . $u['id'])) { if ($pr) drop_file($pr['avatar']); $f['avatar'] = $img; }
    if ($pr) update('profiles', (int)$pr['id'], $f);
    else insert('profiles', $f + ['user_id' => $u['id'], 'type' => 'member', 'slug' => unique_slug('profiles', $f['display_name']), 'created' => now()]);
    log_event('profile.saved', $f['status']);
    flash($pub ? 'Saved. Your profile is visible in the member directory.' : 'Saved. Your profile is private.');
    redirect('/my/profile');
  });
  $pr = $pr ?: ['display_name' => $u['name'], 'headline' => '', 'bio' => '', 'city' => $u['city'], 'club' => $u['club'], 'status' => 'hidden', 'whatsapp_public' => '', 'avatar' => '', 'slug' => ''];
  my_render('profile', compact('u', 'pr', 'err'), 'My profile', 'Your public <span>profile</span>', 'Optional. Only what you choose here is shown to other supporters. Your email, phone and date of birth always stay private.');
}

function my_roles(array $p): void {
  $u = current_user();
  $has = fn(string $role, ?int $b = null) => (bool)val("SELECT 1 FROM roles WHERE user_id = ? AND role = ? AND status IN ('pending','approved')" . ($b ? ' AND branch_id = ' . (int)$b : ''), [$u['id'], $role]);
  $err = null;
  if (is_post()) $err = attempt(function () use ($u, $has) {
    $want = post('role', 20);
    if ($want !== 'leave' && $u['status'] !== 'active') fail('Your account must be fully active (guardian approval) before you request roles.');
    if ($u['is_minor'] && in_array($want, ['business', 'partner', 'branch_exec', 'legend'], true)) fail('This role is only for members aged 18 and over.');
    $note = post('detail', 600);
    switch ($want) {
      case 'member':
        $b = post_int('branch'); $br = one("SELECT * FROM branches WHERE id = ? AND status = 'active'", [$b]);
        if (!$br) fail('Choose a branch.');
        if ($has('member', $b)) fail('You have already asked to join this branch.');
        insert('roles', ['user_id' => $u['id'], 'role' => 'member', 'branch_id' => $b, 'detail' => $note, 'created' => now()]);
        $msg = $u['name'] . ' asked to join ' . $br['name'] . ".\n\nReview the request: " . url('my/branch/' . $b);
        // Branch executives approve their own members; with no executive, moderators do (decision Q7).
        if ($execs = branch_exec_emails($b)) { foreach ($execs as $e) send_mail($e, 'New member request: ' . $br['name'], $msg); flash('Request sent to the ' . $br['name'] . ' executive.'); }
        else { notify_staff('New member request (branch has no executive yet): ' . $br['name'], $msg . "\nOr in management: " . url('admin/approvals'), 'moderator'); flash('Request sent. This branch has no executive on the platform yet, so our team will confirm you.'); }
        break;
      case 'branch_exec':
        $b = post_int('branch'); $br = one("SELECT * FROM branches WHERE id = ? AND status IN ('active','pending')", [$b]);
        if (!$br) fail('Choose your branch.');
        if ($note === '') fail('Tell us your position on the executive (for example Chairperson or Secretary).');
        if ($has('branch_exec', $b)) fail('You already have a request for this branch.');
        insert('roles', ['user_id' => $u['id'], 'role' => 'branch_exec', 'branch_id' => $b, 'detail' => $note, 'created' => now()]);
        notify_staff('Branch executive request: ' . $br['name'], $u['name'] . ' (' . $u['email'] . ') says: ' . $note . "\n\nReview: " . url('admin/approvals'), 'moderator');
        flash('Request sent. Our team will confirm your position with the branch.'); break;
      case 'business':
        if ($has('business')) fail('You already have a business request.');
        $name = post('org', 120); if ($name === '') fail('Enter the business name.');
        $cipc = strtoupper(post('cipc', 20));
        if ($cipc !== '' && !preg_match('#^\d{4}/\d{6}/\d{2}$#', $cipc)) fail('A CIPC number looks like 2024/123456/07. Leave it empty if you are not registered.');
        $pid = insert('profiles', ['user_id' => $u['id'], 'type' => 'business', 'slug' => unique_slug('profiles', $name), 'display_name' => $name, 'organisation' => $name, 'cipc' => $cipc, 'headline' => post('headline', 140), 'city' => $u['city'], 'status' => 'pending', 'created' => now()]);
        insert('roles', ['user_id' => $u['id'], 'role' => 'business', 'profile_id' => $pid, 'detail' => $note, 'created' => now()]);
        notify_staff('New business to approve: ' . $name, $u['name'] . ' · CIPC: ' . ($cipc ?: 'not registered') . "\n\nReview: " . url('admin/approvals'), 'moderator');
        flash('Business submitted. We will review it and let you know by email.'); break;
      case 'partner':
        if ($has('partner')) fail('You already have a partner request.');
        $name = post('org', 120); if ($name === '') fail('Enter your organisation’s name.');
        $pid = insert('profiles', ['user_id' => $u['id'], 'type' => 'partner', 'slug' => unique_slug('profiles', $name), 'display_name' => $name, 'organisation' => $name, 'website' => clean_https(post('website_url', 200)), 'status' => 'pending', 'created' => now()]);
        insert('roles', ['user_id' => $u['id'], 'role' => 'partner', 'profile_id' => $pid, 'detail' => $note, 'created' => now()]);
        notify_staff('New partner request: ' . $name, $u['name'] . ': ' . $note . "\n\nReview: " . url('admin/approvals'), 'owner');
        flash('Thank you. Our founders will be in touch about the partnership.'); break;
      case 'legend':
        if ($has('legend')) fail('You already have a legend request.');
        if ($note === '') fail('Tell us who you are: the legend, a family member or a representative, and which legend.');
        insert('roles', ['user_id' => $u['id'], 'role' => 'legend', 'detail' => $note, 'created' => now()]);
        notify_staff('Legend contact request', $u['name'] . ' (' . $u['email'] . '): ' . $note . "\n\nReview: " . url('admin/approvals'), 'owner');
        flash('Thank you. Football Connection manages legend profiles on behalf of legends. We will contact you to confirm and agree the text.'); break;
      case 'leave':
        q("UPDATE roles SET status = 'ended', decided_at = ?, decided_by = 'self' WHERE id = ? AND user_id = ? AND role <> 'supporter' AND status IN ('pending','approved')", [now(), post_int('rid'), $u['id']]);
        flash('Role ended.', 'info'); break;
      default: fail('Choose a role.');
    }
    log_event('role.requested', $want);
    redirect('/my/roles');
  });
  $mine = roles_of((int)$u['id']);
  $branches = all("SELECT id, name, city FROM branches WHERE status = 'active' ORDER BY name");
  $allBranches = all("SELECT id, name, city FROM branches WHERE status IN ('active','pending') ORDER BY name");
  $want = getq('want');
  my_render('roles', compact('u', 'mine', 'branches', 'allBranches', 'err', 'want'), 'My roles', 'Your <span>roles</span>', 'One account, several roles. Each one is checked by the right people before it switches on.');
}

function card_name(string $name): string { $parts = preg_split('/\s+/', trim($name)); return $parts[0] . (count($parts) > 1 ? ' ' . mb_substr(end($parts), 0, 1) . '.' : ''); }
function card_branches(int $uid): array { return all("SELECT b.name, b.slug, r.role FROM roles r JOIN branches b ON b.id = r.branch_id WHERE r.user_id = ? AND r.status = 'approved' AND r.role IN ('member','branch_exec') ORDER BY b.name", [$uid]); }
function my_card(array $p): void {
  $u = current_user();
  mark_seen($u, 'card');
  $branches = card_branches((int)$u['id']);
  $check = url('card/' . $u['member_code']);
  render('my/card', ['u' => $u, 'branches' => $branches, 'check' => $check, 'shown' => card_name($u['name']), 'h1' => 'Your membership <span>card</span>', 'lede' => 'Show it at branch meetings and events. Scanning the code confirms you are a member; it never shows your contact details.'], ['title' => 'Membership card', 'noindex' => true, 'theme' => 'my', 'scripts' => ['qrcode.js']]);
}

function my_data(array $p): void {
  $u = current_user();
  $err = null;
  if (is_post()) $err = attempt(function () use (&$u) {
    $act = post('act', 20);
    if ($act === 'details') {
      update('users', (int)$u['id'], ['name' => post('name', 120) ?: $u['name'], 'phone' => post('phone', 20), 'whatsapp' => post('whatsapp', 20), 'city' => post('city', 80), 'club' => post('club', 80), 'updates_opt_in' => empty($_POST['updates']) ? 0 : 1]);
      log_event('account.updated'); flash('Details saved.');
    } elseif ($act === 'password') {
      if (!password_verify((string)($_POST['current'] ?? ''), $u['hash'])) fail('Your current password is not correct.');
      if ($e = password_problem((string)($_POST['pw'] ?? ''), (string)($_POST['pw2'] ?? ''))) fail($e);
      $u = set_password($u, (string)$_POST['pw']); $_SESSION['pwv'] = (int)$u['pwv'];
      send_mail($u['email'], 'Your Football Connection password was changed', "Sawubona,\n\nYour password was changed on " . date('j M Y H:i') . ".\nIf this was not you, contact " . OWNER_EMAIL . " immediately.");
      log_event('password.changed'); flash('Password changed. Other devices have been signed out.');
    } elseif ($act === 'guardian') {
      if (!$u['is_minor']) fail('Only needed for members under 18.');
      $ge = norm_email(post('g_email', 200));
      if (!filter_var($ge, FILTER_VALIDATE_EMAIL) || $ge === $u['email']) fail('Enter your parent or guardian’s own email address.');
      if (!rate_ok('guardian:' . $u['id'], 3, 60)) fail('Please wait an hour before sending another request.');
      update('users', (int)$u['id'], ['guardian_name' => post('g_name', 120) ?: $u['guardian_name'], 'guardian_email' => $ge, 'guardian_phone' => post('g_phone', 20) ?: $u['guardian_phone']]);
      require_once APP_DIR . '/handlers/auth.php';
      send_guardian_request(user_by_id((int)$u['id']));
      log_event('guardian.requested'); flash('We emailed your parent or guardian.');
    } elseif ($act === 'doc') {
      $label = post('label', 80); if ($label === '') fail('Say what the document is.');
      if ((int)val('SELECT COUNT(*) FROM documents WHERE user_id = ?', [$u['id']]) >= 10) fail('You can keep up to 10 documents. Remove one first.');
      $file = store_upload('file', 'doc', 'doc-' . $u['id'], true, 'docs'); if (!$file) fail('Choose a file.');
      insert('documents', ['user_id' => $u['id'], 'label' => $label, 'file' => $file, 'created' => now()]);
      log_event('document.added', $label); flash('Document stored privately.');
    } elseif ($act === 'doc_del') {
      $d = one('SELECT * FROM documents WHERE id = ? AND user_id = ?', [post_int('id'), $u['id']]);
      if ($d) { drop_file($d['file']); q('DELETE FROM documents WHERE id = ?', [$d['id']]); log_event('document.removed', $d['label']); flash('Document removed.'); }
    } elseif ($act === 'delete') {
      if (empty($_POST['confirm'])) fail('Tick the box to confirm.');
      update('users', (int)$u['id'], ['delete_requested_at' => now()]);
      notify_staff('Account deletion request', $u['name'] . ' (' . $u['email'] . ") asked for their account and data to be deleted.\n\nProcess within 30 days: " . url('admin/members/' . $u['id']), 'owner');
      log_event('account.delete_requested'); flash('Your request is recorded. We will delete your account and data within 30 days and email you when it is done.');
    }
    redirect('/my/data');
  });
  $u = user_by_id((int)$u['id']);
  $docs = all('SELECT * FROM documents WHERE user_id = ? ORDER BY created DESC', [$u['id']]);
  my_render('data', compact('u', 'docs', 'err'), 'My data', 'Your information, <span>your choice</span>', 'Under POPIA you can see, correct, download or delete what we hold about you. Information Officers: ' . INFO_OFFICERS . ' · ' . PRIVACY_EMAIL);
}

/* POPIA access request: everything we hold about the signed-in member, as one file. */
function my_export(array $p): void {
  $u = current_user(); $uid = (int)$u['id'];
  $me = $u; unset($me['hash'], $me['pwv']);
  $out = [
    'exported' => now(), 'notice' => 'Everything Football Connection holds about this account. Questions: ' . PRIVACY_EMAIL,
    'account' => $me,
    'roles' => all('SELECT role, status, branch_id, detail, decided_by, decided_at, decision_note, created FROM roles WHERE user_id = ?', [$uid]),
    'profiles' => all('SELECT * FROM profiles WHERE user_id = ?', [$uid]),
    'listings' => all('SELECT * FROM listings WHERE user_id = ?', [$uid]),
    'opportunities' => all('SELECT * FROM opportunities WHERE user_id = ?', [$uid]),
    'quote_requests_sent' => all('SELECT * FROM quotes WHERE from_user = ?', [$uid]),
    'branch_posts' => all('SELECT * FROM branch_posts WHERE user_id = ?', [$uid]),
    'memorial_nominations' => all('SELECT * FROM memorials WHERE submitted_by = ?', [$uid]),
    'memorial_messages' => all('SELECT memorial_id, message, candle, status, created FROM memorial_messages WHERE user_id = ?', [$uid]),
    'rights_requests' => all('SELECT * FROM rights WHERE user_id = ?', [$uid]),
    'enquiries' => all('SELECT kind, topic, message, fields, status, created FROM enquiries WHERE user_id = ? OR email = ?', [$uid, $u['email']]),
    'documents' => all('SELECT label, created FROM documents WHERE user_id = ?', [$uid]),
    'activity' => all('SELECT t, action, detail, ip FROM activity WHERE who = ? ORDER BY id DESC LIMIT 500', [$u['email']]),
  ];
  log_event('account.exported');
  header('Content-Type: application/json; charset=utf-8');
  header('Content-Disposition: attachment; filename="football-connection-my-data-' . date('Y-m-d') . '.json"');
  echo json_encode($out, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}

/* Private files: only the owner, or a moderator (logged), may open them. */
function send_private_file(string $rel, string $label, bool $byStaff): void {
  $path = file_path($rel);
  if (!$path || !str_starts_with($rel, 'private/') || !is_file($path)) abort(404);
  if ($byStaff) log_event('document.viewed_by_staff', $label);
  header('Content-Type: ' . (new finfo(FILEINFO_MIME_TYPE))->file($path));
  header('Content-Disposition: inline; filename="' . basename($path) . '"');
  header('Content-Length: ' . filesize($path));
  header('Cache-Control: private, no-store');
  readfile($path);
}
function my_file(array $p): void {
  $u = current_user();
  $kind = getq('k', 10) ?: 'doc'; $id = (int)$p['id'];
  $row = $kind === 'rights' ? one('SELECT user_id, file, title AS label FROM rights WHERE id = ?', [$id]) : one('SELECT user_id, file, label FROM documents WHERE id = ?', [$id]);
  if (!$row || !$row['file']) abort(404);
  $own = (int)$row['user_id'] === (int)$u['id'];
  if (!$own && !is_staff($u, 'moderator')) abort(404);
  send_private_file($row['file'], $row['label'], !$own);
}

function my_rights(array $p): void {
  $u = current_user();
  $err = null;
  if (is_post()) $err = attempt(function () use ($u) {
    $title = post('title', 140); if ($title === '') fail('Name the asset you want cleared.');
    $type = isset(ASSET_TYPES[$_POST['asset_type'] ?? '']) ? $_POST['asset_type'] : 'other';
    $file = store_upload('file', 'asset', 'rights-' . $u['id'], true, 'rights');
    insert('rights', ['user_id' => $u['id'], 'title' => $title, 'asset_type' => $type, 'usage_scope' => post('usage_scope', 300), 'territory' => post('territory', 120), 'description' => post('description', 2000), 'file' => $file ?? '', 'created' => now()]);
    notify_staff('Rights request: ' . $title, $u['name'] . " submitted a rights clearance request.\n\nReview: " . url('admin/rights'), 'moderator');
    log_event('rights.submitted', $title); flash('Request submitted. Nothing is released until our team clears it.'); redirect('/my/rights');
  });
  $mine = all('SELECT * FROM rights WHERE user_id = ? ORDER BY created DESC', [$u['id']]);
  my_render('rights', compact('mine', 'err'), 'Rights clearance', 'Rights <span>clearance</span>', 'Want to use match footage, photos, logos or music from the Football Connection network? Ask here first. Our team checks who owns it before anything is released.');
}

function my_business(array $p): void {
  $u = current_user();
  $pr = one("SELECT * FROM profiles WHERE user_id = ? AND type = 'business' ORDER BY id DESC LIMIT 1", [$u['id']]);
  if (!$pr || !has_role($u, 'business')) { my_render('locked', ['to' => '/my/roles', 'label' => 'My roles'], 'My business', 'My <span>business</span>', $pr ? 'Your business is waiting for approval. We will email you when it is live.' : 'List your business under My roles. Listings and quote requests are free.'); return; }
  $pid = (int)$pr['id'];
  $err = null;
  if (is_post()) $err = attempt(function () use ($u, $pr, $pid) {
    $act = post('act', 20);
    if ($act === 'profile') {
      $f = ['display_name' => post('display_name', 120) ?: $pr['display_name'], 'headline' => post('headline', 140), 'bio' => post('bio', 1500), 'city' => post('city', 80), 'website' => clean_https(post('website', 200)), 'whatsapp_public' => post('whatsapp_public', 20), 'updated' => now()];
      if ($img = store_upload('logo', 'image', 'biz-' . $pid)) { drop_file($pr['avatar']); $f['avatar'] = $img; }
      $f['status'] = !empty($_POST['hide']) ? 'hidden' : 'published';
      update('profiles', $pid, $f); log_event('business.updated', $f['display_name']); flash('Business profile saved.');
    } elseif ($act === 'listing') {
      $title = post('title', 120); if ($title === '') fail('Give the listing a title.');
      $cat = in_array($_POST['category'] ?? '', LISTING_CATS, true) ? $_POST['category'] : 'Other';
      $row = ['title' => $title, 'category' => $cat, 'description' => post('description', 1500), 'price_text' => post('price_text', 80), 'area' => post('area', 80)];
      if ($img = store_upload('photo', 'image', 'listing-' . $pid)) $row['photo'] = $img;
      $lid = post_int('lid');
      if ($lid) {
        $old = one('SELECT * FROM listings WHERE id = ? AND profile_id = ?', [$lid, $pid]); if (!$old) fail('Listing not found.');
        if (isset($row['photo'])) drop_file($old['photo'] ?? '');
        update('listings', $lid, $row);
      } else {
        if ((int)val("SELECT COUNT(*) FROM listings WHERE profile_id = ? AND status <> 'removed'", [$pid]) >= MAX_LISTINGS) fail('You can have up to ' . MAX_LISTINGS . ' listings. Remove one first.');
        insert('listings', $row + ['profile_id' => $pid, 'user_id' => $u['id'], 'status' => 'active', 'created' => now()]);
      }
      log_event('listing.saved', $title); flash('Listing saved.');
    } elseif ($act === 'lstatus') {
      $st = in_array($_POST['status'] ?? '', ['active', 'paused', 'removed'], true) ? $_POST['status'] : 'paused';
      q('UPDATE listings SET status = ? WHERE id = ? AND profile_id = ?', [$st, post_int('lid'), $pid]); flash('Listing updated.');
    } elseif ($act === 'quote') {
      q('UPDATE quotes SET status = ? WHERE id = ? AND listing_id IN (SELECT id FROM listings WHERE profile_id = ?)', [post('status', 10) === 'closed' ? 'closed' : 'replied', post_int('qid'), $pid]); flash('Updated.');
    }
    redirect('/my/business');
  });
  $pr = one('SELECT * FROM profiles WHERE id = ?', [$pid]);
  $listings = all("SELECT * FROM listings WHERE profile_id = ? AND status <> 'removed' ORDER BY created DESC", [$pid]);
  $quotes = all('SELECT q.*, l.title, u.name, u.email FROM quotes q JOIN listings l ON l.id = q.listing_id LEFT JOIN users u ON u.id = q.from_user WHERE l.profile_id = ? ORDER BY q.created DESC LIMIT 50', [$pid]);
  $edit = getq('edit') !== '' ? one('SELECT * FROM listings WHERE id = ? AND profile_id = ?', [(int)getq('edit'), $pid]) : null;
  my_render('business', compact('pr', 'listings', 'quotes', 'edit', 'err'), 'My business', h($pr['display_name']), $pr['verified'] ? 'Verified business. Listings and quote requests are free.' : 'Listings and quote requests are free. You agree prices and payment directly with your customer.');
}

function my_opportunities(array $p): void {
  $u = current_user();
  $profiles = all("SELECT * FROM profiles WHERE user_id = ? AND type IN ('business','partner') AND status IN ('published','hidden')", [$u['id']]);
  if (!$profiles) { my_render('locked', ['to' => '/my/roles', 'label' => 'My roles'], 'Opportunities', 'For businesses and <span>partners</span>', 'Once your business or partner profile is approved, you can post opportunities here.'); return; }
  $ids = array_map('intval', array_column($profiles, 'id'));
  $err = null;
  if (is_post()) $err = attempt(function () use ($u, $ids) {
    if (post('act', 10) === 'status') {
      q('UPDATE opportunities SET status = ? WHERE id = ? AND profile_id IN (' . in_list($ids) . ')', [post('status', 10) === 'open' ? 'open' : 'closed', post_int('oid')]);
    } else {
      $pid = post_int('profile'); if (!in_array($pid, $ids, true)) fail('Choose who is posting.');
      $title = post('title', 140); if ($title === '') fail('Give it a title.');
      $cat = isset(OPP_CATS[$_POST['category'] ?? '']) ? $_POST['category'] : 'event';
      $dl = post('deadline', 10); if ($dl !== '' && !valid_date($dl)) $dl = '';
      insert('opportunities', ['profile_id' => $pid, 'user_id' => $u['id'], 'title' => $title, 'category' => $cat, 'description' => post('description', 3000), 'location' => post('location', 120), 'deadline' => $dl, 'status' => 'open', 'created' => now()]);
      log_event('opportunity.posted', $title); flash('Posted. It is live on the opportunities page.');
    }
    redirect('/my/opportunities');
  });
  $mine = all('SELECT o.*, p.display_name FROM opportunities o JOIN profiles p ON p.id = o.profile_id WHERE o.profile_id IN (' . in_list($ids) . ") AND o.status <> 'removed' ORDER BY o.created DESC");
  my_render('opportunities', compact('profiles', 'mine', 'err'), 'Post opportunities', 'Post an <span>opportunity</span>', 'Trials, jobs, sponsorships, events and volunteering. Explain how to apply in the description.');
}

/* Partner view (decision Q17): combined figures only. Any figure below SMALL_COUNT is shown as
   "fewer than 5", so a small region or group can never point to individual people. */
function my_partner(array $p): void {
  $u = current_user();
  if (!has_role($u, 'partner') && !is_staff($u)) { my_render('locked', ['to' => '/my/roles', 'label' => 'My roles'], 'Partner view', 'For <span>partners</span>', 'Request partner access under My roles.'); return; }
  $pr = one("SELECT * FROM profiles WHERE user_id = ? AND type = 'partner' ORDER BY id DESC LIMIT 1", [$u['id']]);
  if ($pr) mark_seen($u, 'partner');
  $f = platform_figures();
  $stats =['Active members' => $f['members'], 'Verified branches' => $f['branches'], 'Branch memberships' => $f['memberships'], 'Supporter businesses' => $f['businesses'], 'Marketplace listings' => $f['listings'], 'Quote requests sent' => $f['quotes'], 'Branch events posted' => $f['events'], 'Opportunities posted' => $f['opps'], 'Members aged 35 or younger' => $f['youth']];
  $regions = all("SELECT b.region, COUNT(r.id) AS n FROM branches b LEFT JOIN roles r ON r.branch_id = b.id AND r.status = 'approved' AND r.role IN ('member','branch_exec') WHERE b.status = 'active' GROUP BY b.region ORDER BY n DESC");
  $opps = $pr ? all('SELECT * FROM opportunities WHERE profile_id = ? ORDER BY created DESC', [$pr['id']]) : [];
  log_event('partner.viewed_figures', $pr['display_name'] ?? 'staff');
  my_render('partner', compact('stats', 'regions', 'opps'), 'Partner view', 'Impact at a <span>glance</span>', 'Combined figures across the platform. Individual members’ details are never shared with partners, and figures under 5 are not shown exactly.');
}

/* Branch executive tools (decision Q8): names and card numbers only, never phone numbers. */
function my_branch(array $p): void {
  $u = current_user();
  $mine = exec_branch_ids($u);
  $bid = (int)$p['id'];
  $staff = is_staff($u, 'moderator');
  if (!in_array($bid, $mine, true) && !$staff) deny('Only an approved executive of this branch can manage it. You can ask for executive access under My roles.');
  $b = one('SELECT * FROM branches WHERE id = ?', [$bid]); if (!$b) abort(404);
  $err = null;
  if (is_post()) $err = attempt(function () use ($u, $b, $bid) {
    $act = post('act', 20);
    if ($act === 'decide') {
      $r = one("SELECT r.*, u.email, u.name FROM roles r JOIN users u ON u.id = r.user_id WHERE r.id = ? AND r.branch_id = ? AND r.role = 'member' AND r.status = 'pending'", [post_int('rid'), $bid]);
      if (!$r) fail('Request not found.');
      $ok = post('decision', 10) === 'approve'; $note = post('note', 200);
      update('roles', (int)$r['id'], ['status' => $ok ? 'approved' : 'rejected', 'decided_by' => $u['email'], 'decided_at' => now(), 'decision_note' => $note]);
      send_mail($r['email'], $ok ? 'Welcome to ' . $b['name'] : 'Your request to join ' . $b['name'], $ok
        ? "Sawubona " . first_name($r['name']) . ",\n\nYou are now a member of " . $b['name'] . " on Football Connection. See branch notices: " . url('branches/' . $b['slug'])
        : "Sawubona " . first_name($r['name']) . ",\n\nThe branch executive could not confirm your membership" . ($note ? ': ' . $note : '.') . "\nYou can contact the branch through its page: " . url('branches/' . $b['slug']));
      log_event($ok ? 'member.approved' : 'member.declined', $r['email'] . ' · ' . $b['name']); flash($ok ? 'Member approved.' : 'Request declined.');
    } elseif ($act === 'remove') {
      q("UPDATE roles SET status = 'ended', decided_by = ?, decided_at = ? WHERE id = ? AND branch_id = ? AND role = 'member'", [$u['email'], now(), post_int('rid'), $bid]);
      log_event('member.removed', $b['name']); flash('Member removed from the branch.');
    } elseif ($act === 'post') {
      $title = post('title', 140); if ($title === '') fail('Give the notice a title.');
      $kind = post('kind', 10) === 'event' ? 'event' : 'notice';
      $date = post('event_date', 10); if ($kind === 'event' && !valid_date($date)) fail('Choose the event date.');
      $body = post('body', 3000);
      insert('branch_posts', ['branch_id' => $bid, 'user_id' => $u['id'], 'kind' => $kind, 'title' => $title, 'body' => $body, 'event_date' => $kind === 'event' ? $date : '', 'location' => post('location', 160), 'members_only' => empty($_POST['public']) ? 1 : 0, 'created' => now()]);
      if (!empty($_POST['email_members'])) {
        $to = all("SELECT u.email FROM roles r JOIN users u ON u.id = r.user_id WHERE r.branch_id = ? AND r.role IN ('member','branch_exec') AND r.status = 'approved' AND u.status = 'active'", [$bid]);
        foreach ($to as $m) send_mail($m['email'], $b['name'] . ': ' . $title, $body . ($kind === 'event' ? "\n\nDate: " . fdate($date) . "\nWhere: " . post('location', 160) : '') . "\n\n" . url('branches/' . $b['slug']));
      }
      log_event('branch.posted', $title); flash('Posted.');
    } elseif ($act === 'del_post') {
      q('DELETE FROM branch_posts WHERE id = ? AND branch_id = ?', [post_int('pid'), $bid]); flash('Removed.');
    } elseif ($act === 'details') {
      $wa = trim(post('whatsapp_link', 200));
      if ($wa !== '' && !preg_match('#^https://(chat\.whatsapp\.com|wa\.me)/[A-Za-z0-9/?=_-]+$#', $wa)) fail('Paste a WhatsApp group invite link (https://chat.whatsapp.com/…).');
      update('branches', $bid, ['meeting_place' => post('meeting_place', 160), 'meeting_time' => post('meeting_time', 120), 'about' => post('about', 800), 'whatsapp_link' => $wa]);
      log_event('branch.updated', $b['name']); flash('Branch details saved.');
    }
    redirect('/my/branch/' . $bid);
  });
  $req = all("SELECT r.id, r.detail, r.created, u.name FROM roles r JOIN users u ON u.id = r.user_id WHERE r.branch_id = ? AND r.role = 'member' AND r.status = 'pending' ORDER BY r.created", [$bid]);
  $members = all("SELECT r.id, r.role, r.decided_at, u.name, u.member_code FROM roles r JOIN users u ON u.id = r.user_id WHERE r.branch_id = ? AND r.role IN ('member','branch_exec') AND r.status = 'approved' ORDER BY u.name", [$bid]);
  $posts = all('SELECT * FROM branch_posts WHERE branch_id = ? ORDER BY created DESC LIMIT 30', [$bid]);
  $others = count($mine) > 1 ? all('SELECT id, name FROM branches WHERE id IN (' . in_list($mine) . ') ORDER BY name') : [];
  my_render('branch', compact('b', 'bid', 'req', 'members', 'posts', 'others', 'err'), 'Manage ' . $b['name'], 'Manage <span>' . h($b['name']) . '</span>', 'You see members’ names and card numbers only. Reach them through branch notices and emails sent by the platform.');
}
