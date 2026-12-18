<?php
/* Community: member directory, public profiles, opportunities board and the membership card check.
   Only fields a member chose to publish are shown. Under-18 profiles are never public. */
declare(strict_types=1);

/* Sends a message to a profile's owner by email (Reply-To the sender). Legend and FC-managed
   profiles go to the legends desk instead, never to the legend directly. */
function people_contact_owner(array $pr, ?array $me, string $back): never {
  $msg = post('message', 1500); $err = null;
  if (!$me || $me['status'] !== 'active') $err = 'Sign in to send a message.';
  elseif ($me['is_minor']) $err = 'Members under 18 cannot send messages to other members.';
  elseif ((int)$pr['user_id'] === (int)$me['id']) $err = 'This is your own profile.';
  elseif (mb_strlen($msg) < 10) $err = 'Write a little more so they know what you need.';
  elseif (!rate_ok('msg:' . $me['id'], 8, 60)) $err = 'Please wait a while before sending more messages.';
  if ($err) { $_SESSION['form_err'] = $err; redirect($back); }
  if ($pr['type'] === 'legend' || $pr['managed_by_fc'] || !$pr['user_id']) {
    save_enquiry('legend-enquiry', ['name' => $me['name'], 'email' => $me['email'], 'topic' => 'About ' . $pr['display_name'], 'message' => $msg, 'page' => $back, 'legend' => $pr['display_name']], $me);
    flash('Sent to the Football Connection legends desk, who look after this profile.');
  } else {
    if ($to = user_by_id((int)$pr['user_id'])) send_mail($to['email'], 'Message via Football Connection from ' . $me['name'], $msg . "\n\nReply to this email to answer " . first_name($me['name']) . ' directly.', $me['email']);
    flash('Message sent. They will reply to your email.');
  }
  log_event('profile.contacted', $pr['display_name']);
  redirect($back);
}

function people_directory(array $p): void {
  $type = getq('t', 10); $qs = getq('q', 80);
  $types = ['' => 'Everyone', 'member' => 'Supporters', 'business' => 'Businesses', 'partner' => 'Partners'];
  if (!isset($types[$type])) $type = '';
  $where = "p.status = 'published' AND p.type IN ('member','business','partner') AND (p.type <> 'member' OR (u.is_minor = 0 AND u.status = 'active'))"; $params = [];
  if ($type !== '') { $where .= ' AND p.type = ?'; $params[] = $type; }
  if ($qs !== '') { $where .= ' AND (p.display_name LIKE ? OR p.headline LIKE ? OR p.city LIKE ?)'; array_push($params, "%$qs%", "%$qs%", "%$qs%"); }
  $rows = all("SELECT p.* FROM profiles p LEFT JOIN users u ON u.id = p.user_id WHERE $where ORDER BY p.verified DESC, p.views DESC, p.display_name LIMIT 150", $params);
  render('people/directory', compact('rows', 'type', 'types', 'qs'), ['title' => 'Member directory', 'desc' => 'Supporters, supporter businesses and partners on Football Connection who have chosen to be seen. Contact details stay private.']);
}
function profile_url(array $pr): string { return (['business' => '/marketplace/', 'legend' => '/legends/'][$pr['type']] ?? '/people/') . $pr['slug']; }

function people_show(array $p): void {
  $pr = one('SELECT p.*, u.is_minor, u.status AS ustatus FROM profiles p LEFT JOIN users u ON u.id = p.user_id WHERE p.slug = ?', [$p['slug']]);
  if ($pr && in_array($pr['type'], ['business', 'legend'], true)) redirect(profile_url($pr), 301);
  $me = current_user();
  $owner = $me && $pr && (int)$pr['user_id'] === (int)$me['id'];
  $public = $pr && $pr['status'] === 'published' && !($pr['type'] === 'member' && ((int)$pr['is_minor'] === 1 || $pr['ustatus'] !== 'active'));
  if (!$pr || (!$public && !$owner && !is_staff($me))) abort(404);
  if (!$owner && empty($_SESSION['viewed'][$pr['id']])) { q('UPDATE profiles SET views = views + 1 WHERE id = ?', [$pr['id']]); $_SESSION['viewed'][$pr['id']] = 1; }
  if (is_post()) people_contact_owner($pr, $me, '/people/' . $pr['slug']);
  $badges = all('SELECT b.* FROM profile_badges pb JOIN badges b ON b.id = pb.badge_id WHERE pb.profile_id = ?', [$pr['id']]);
  $opps = all("SELECT * FROM opportunities WHERE profile_id = ? AND status = 'open' AND (deadline = '' OR deadline >= ?) ORDER BY created DESC", [$pr['id'], today()]);
  $err = $_SESSION['form_err'] ?? null; unset($_SESSION['form_err']);
  render('people/show', compact('pr', 'me', 'owner', 'public', 'badges', 'opps', 'err'), ['title' => $pr['display_name'], 'noindex' => !$public, 'desc' => $pr['headline'] ?: PROFILE_TYPES[$pr['type']] . ' on Football Connection']);
}

function people_opportunities(array $p): void {
  $cat = getq('cat', 20);
  $params = [today()]; $where = "o.status = 'open' AND p.status = 'published' AND (o.deadline = '' OR o.deadline >= ?)";
  if (isset(OPP_CATS[$cat])) { $where .= ' AND o.category = ?'; $params[] = $cat; } else $cat = '';
  $rows = all("SELECT o.*, p.display_name, p.slug, p.type FROM opportunities o JOIN profiles p ON p.id = o.profile_id WHERE $where ORDER BY o.created DESC LIMIT 100", $params);
  render('people/opportunities', compact('rows', 'cat'), ['title' => 'Opportunities', 'desc' => 'Trials, jobs, sponsorships, events and volunteering from verified businesses and partners in the Football Connection network.']);
}

/* Opened by scanning a membership card QR (decision Q16): first name, surname initial, status and branches. Nothing else. */
function people_card_check(array $p): void {
  $c = strtoupper($p['code']);
  $u = preg_match('/^FC-[A-F0-9]{6}$/', $c) ? one('SELECT * FROM users WHERE member_code = ?', [$c]) : null;
  if ($u && in_array($u['status'], ['removed', 'unverified', 'invited'], true)) $u = null;
  require_once APP_DIR . '/handlers/my.php';
  render('people/card_check', ['c' => $c, 'm' => $u ? ['shown' => card_name($u['name']), 'active' => $u['status'] === 'active', 'branches' => card_branches((int)$u['id'])] : null], ['title' => 'Membership check', 'noindex' => true]);
}
