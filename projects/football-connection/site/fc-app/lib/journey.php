<?php
/* The journey map: every member sees the road for each path they are on, built from what has
   actually happened in the database, never from a stored checklist that can drift.
   A step is one of: done, now (the member's next action), wait (with our team or a branch), next. */

function mark_seen(array $u, string $key): void {
  $have = array_filter(explode(',', (string)($u['seen'] ?? '')));
  if (in_array($key, $have, true)) return;
  $have[] = $key;
  try { q('UPDATE users SET seen = ? WHERE id = ?', [implode(',', $have), $u['id']]); } catch (Throwable $e) {}
}
function has_seen(array $u, string $key): bool { return in_array($key, explode(',', (string)($u['seen'] ?? '')), true); }

/* Turns a list of [label, hint, href, state-or-bool] into steps where only the first open step is "now". */
function journey_track(string $key, string $title, array $steps): array {
  $out = []; $nowSet = false; $done = 0;
  foreach ($steps as [$label, $hint, $href, $state]) {
    if ($state === true) $state = 'done';
    elseif ($state === false) $state = $nowSet ? 'next' : 'now';
    if ($state === 'now') { if ($nowSet) $state = 'next'; else $nowSet = true; }
    if ($state === 'wait') $nowSet = true;   // nothing to do until the team or branch answers
    if ($state === 'done') $done++;
    $out[] = compact('label', 'hint', 'href', 'state');
  }
  return ['key' => $key, 'title' => $title, 'steps' => $out, 'done' => $done, 'total' => count($out), 'complete' => $done === count($out)];
}

function role_state(array $roles, string $role): string {
  $st = '';
  foreach ($roles as $r) if ($r['role'] === $role) { if ($r['status'] === 'approved') return 'approved'; if ($r['status'] === 'pending') $st = 'pending'; elseif ($st === '') $st = $r['status']; }
  return $st;   // '' when never requested
}

function journeys_for(array $u): array {
  $uid = (int)$u['id'];
  $roles = roles_of($uid);
  $active = $u['status'] === 'active';
  $intent = (string)($u['intent'] ?? 'supporter');
  $tracks = [];

  /* Everyone: the supporter road. */
  $memberSt = role_state($roles, 'member');
  $inBranch = (bool)member_branch_ids($u);
  $steps = [
    ['Create your account', 'Done. Welcome to the family.', '', true],
    ['Confirm your email', 'Open the link we emailed you.', '', $u['status'] !== 'unverified'],
  ];
  if ($u['is_minor']) $steps[] = ['Guardian approval', 'Your parent or guardian approves your account by email.', '/my/data#guardian', $active ? true : 'wait'];
  $steps[] = ['Open your membership card', 'Your digital card with a QR code for branch meetings.', '/my/card', has_seen($u, 'card')];
  $steps[] = ['Tell us your area and club', 'So we can point you to branches and events near you.', '/my/data', trim($u['city']) !== '' && trim($u['club']) !== ''];
  $steps[] = ['Join your branch', $memberSt === 'pending' ? 'Request sent. The branch executive (or our team) will confirm you.' : 'Branches are where supporters organise and look after one another.', '/my/roles#join-branch', $inBranch ? true : ($memberSt === 'pending' ? 'wait' : false)];
  $steps[] = ['Follow the latest updates', 'News, photos and videos, live from our Facebook page.', '/updates', has_seen($u, 'updates')];
  $tracks[] = journey_track('supporter', 'Supporter', $steps);

  /* Branch executive. */
  $st = role_state($roles, 'branch_exec');
  if ($st !== '' || $intent === 'branch_exec') {
    $bids = exec_branch_ids($u); $b = $bids ? one('SELECT * FROM branches WHERE id = ?', [$bids[0]]) : null;
    $waiting = $bids ? (int)val("SELECT COUNT(*) FROM roles WHERE branch_id IN (" . in_list($bids) . ") AND role = 'member' AND status = 'pending'", []) : 0;
    $posted = $bids ? (bool)val('SELECT 1 FROM branch_posts WHERE branch_id IN (' . in_list($bids) . ')', []) : false;
    $tracks[] = journey_track('branch_exec', 'Branch executive', [
      ['Request your executive role', 'Tell us your position, for example Chairperson or Secretary.', '/my/roles?want=branch_exec#role-branch_exec', $st !== '' && $st !== 'rejected'],
      ['Our moderators confirm you', 'We check your position with the branch.', '', $st === 'approved' ? true : ($st === 'pending' ? 'wait' : false)],
      ['Complete your branch page', 'Add a short about, where you meet and when.', $b ? '/my/branch/' . $b['id'] : '', $b && trim($b['about']) !== '' && trim($b['meeting_place']) !== ''],
      ['Welcome your members', $waiting ? $waiting . ' supporter' . ($waiting > 1 ? 's are' : ' is') . ' waiting for you.' : 'Approve supporters who ask to join your branch.', $b ? '/my/branch/' . $b['id'] : '', $b ? $waiting === 0 : false],
      ['Post your first notice or event', 'Members see it on their dashboard and your branch page.', $b ? '/my/branch/' . $b['id'] : '', $posted],
    ]);
  }

  /* Business. */
  $st = role_state($roles, 'business');
  if ($st !== '' || $intent === 'business') {
    $pr = one("SELECT * FROM profiles WHERE user_id = ? AND type = 'business' ORDER BY id DESC LIMIT 1", [$uid]);
    $listings = $pr ? (int)val("SELECT COUNT(*) FROM listings WHERE profile_id = ? AND status <> 'removed'", [$pr['id']]) : 0;
    $newQ = $pr ? (int)val("SELECT COUNT(*) FROM quotes q JOIN listings l ON l.id = q.listing_id WHERE l.profile_id = ? AND q.status = 'new'", [$pr['id']]) : 0;
    $anyQ = $pr ? (bool)val('SELECT 1 FROM quotes q JOIN listings l ON l.id = q.listing_id WHERE l.profile_id = ?', [$pr['id']]) : false;
    $tracks[] = journey_track('business', 'Supporter business', [
      ['Add your business', 'Name, what you do, and your CIPC number if registered.', '/my/roles?want=business#role-business', $st !== '' && $st !== 'rejected'],
      ['Our moderators approve it', 'Usually within a few working days.', '', $st === 'approved' ? true : ($st === 'pending' ? 'wait' : false)],
      ['Complete your business profile', 'A logo, a short description and where you work.', '/my/business', $pr && $st === 'approved' && trim($pr['bio']) !== ''],
      ['List what you offer', 'Up to ' . MAX_LISTINGS . ' products or services. Listing is free.', '/my/business', $listings > 0],
      ['Get the Verified badge', $pr && $pr['cipc'] !== '' ? 'We check your registration on BizPortal.' : 'Add your CIPC number so we can check it on BizPortal.', '/my/business', $pr && $pr['verified'] ? true : ($pr && $pr['cipc'] !== '' && $st === 'approved' ? 'wait' : false)],
      ['Answer quote requests', $newQ ? $newQ . ' new request' . ($newQ > 1 ? 's' : '') . ' waiting.' : 'Customers ask for quotes; you agree price and payment directly.', '/my/business', $anyQ && $newQ === 0],
    ]);
  }

  /* Partner. */
  $st = role_state($roles, 'partner');
  if ($st !== '' || $intent === 'partner') {
    $pr = one("SELECT id FROM profiles WHERE user_id = ? AND type = 'partner' ORDER BY id DESC LIMIT 1", [$uid]);
    $opp = $pr ? (bool)val('SELECT 1 FROM opportunities WHERE profile_id = ?', [$pr['id']]) : false;
    $tracks[] = journey_track('partner', 'Partner', [
      ['Request partner access', 'Tell us about your organisation and what you hope to support.', '/my/roles?want=partner#role-partner', $st !== '' && $st !== 'rejected'],
      ['Meet our founders', 'Partners are approved by the founders after a conversation.', '', $st === 'approved' ? true : ($st === 'pending' ? 'wait' : false)],
      ['See the impact figures', 'Combined numbers only. No member’s details are ever shared.', '/my/partner', has_seen($u, 'partner')],
      ['Post an opportunity', 'A job, sponsorship, event or volunteering call.', '/my/opportunities', $opp],
    ]);
  }

  /* Legend or family representative. */
  $st = role_state($roles, 'legend');
  if ($st !== '' || $intent === 'legend') {
    $pid = (int)val("SELECT profile_id FROM roles WHERE user_id = ? AND role = 'legend' AND status = 'approved' AND profile_id IS NOT NULL ORDER BY id DESC LIMIT 1", [$uid]);
    $lp = $pid ? one('SELECT * FROM profiles WHERE id = ?', [$pid]) : null;
    $tracks[] = journey_track('legend', 'Legend', [
      ['Introduce yourself', 'The legend, a family member or a representative, and which legend.', '/my/roles?want=legend#role-legend', $st !== '' && $st !== 'rejected'],
      ['We confirm who you are', 'Our founders contact you personally.', '', $st === 'approved' ? true : ($st === 'pending' ? 'wait' : false)],
      ['Agree your profile text', 'Nothing is published until you or the family approve it.', '/contact', $lp && $lp['approved_by_subject'] !== '' ? true : ($st === 'approved' ? 'wait' : false)],
      ['Your profile goes live', 'Supporters can read your story and send messages of respect.', $lp ? '/legends/' . $lp['slug'] : '', $lp && $lp['status'] === 'published' ? true : ($lp && $lp['approved_by_subject'] !== '' ? 'wait' : false)],
    ]);
  }

  // The path they chose at sign-up comes first, then the supporter road.
  usort($tracks, fn($a, $b) => ($b['key'] === $intent) <=> ($a['key'] === $intent));
  return $tracks;
}

/* The single most useful next action across all tracks, for the big button. */
function journey_next(array $tracks): ?array {
  foreach ($tracks as $t) foreach ($t['steps'] as $s) if ($s['state'] === 'now' && $s['href'] !== '') return $s + ['track' => $t['title']];
  return null;
}
