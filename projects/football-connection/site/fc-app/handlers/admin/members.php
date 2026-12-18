<?php
/* Members: search, view, suspend or restore, and complete POPIA deletion requests (30 days). */
declare(strict_types=1);

const MEMBER_FILTERS = ['' => 'All', 'minor' => 'Under 18', 'guardian' => 'Awaiting guardian', 'unverified' => 'Email not confirmed', 'suspended' => 'Suspended', 'delete' => 'Deletion requested'];

function admin_members_index(array $p): void {
  $qs = getq('q', 80); $f = getq('f', 20); if (!isset(MEMBER_FILTERS[$f])) $f = '';
  $where = '1=1'; $a = [];
  if ($qs !== '') { $where .= ' AND (name LIKE ? OR email LIKE ? OR member_code LIKE ? OR city LIKE ?)'; array_push($a, "%$qs%", "%$qs%", "%$qs%", "%$qs%"); }
  $where .= match ($f) { 'minor' => ' AND is_minor = 1', 'guardian' => " AND status = 'guardian_pending'", 'unverified' => " AND status = 'unverified'", 'suspended' => " AND status = 'suspended'", 'delete' => " AND delete_requested_at <> '' AND status <> 'removed'", default => '' };
  $rows = all("SELECT * FROM users WHERE $where ORDER BY created DESC LIMIT 300", $a);
  $total = (int)val('SELECT COUNT(*) FROM users');
  admin_render('members', compact('rows', 'qs', 'f', 'total'), 'Members');
}

function admin_members_show(array $p): void {
  $me = current_user(); $owner = is_owner($me); $id = (int)$p['id'];
  $x = user_by_id($id); if (!$x) abort(404);
  $err = null;
  if (is_post()) {
    try {
      if ($x['staff_role'] === 'owner') throw new RuntimeException('The owner account cannot be changed here.');
      if ($x['staff_role'] !== '' && !$owner) throw new RuntimeException('Only the owner can change a team member’s account.');
      $act = post('act', 20);
      if ($act === 'suspend') { update('users', $id, ['status' => 'suspended', 'pwv' => (int)$x['pwv'] + 1]); log_event('member.suspended', $x['email'] . ' · ' . post('note', 200)); flash('Account suspended and signed out.'); }
      elseif ($act === 'restore') { update('users', $id, ['status' => ($x['is_minor'] && !$x['guardian_consent_at']) ? 'guardian_pending' : 'active']); log_event('member.restored', $x['email']); flash('Account restored.'); }
      elseif ($act === 'resend_verify' && $x['status'] === 'unverified') { $t = issue_token('verify', $x['email'], 48 * 60); send_mail($x['email'], 'Confirm your Football Connection account', "Sawubona,\n\nHere is your link to confirm your email (valid for 48 hours):\n\n" . url('verify?t=' . $t)); log_event('member.verify_resent', $x['email']); flash('Confirmation email sent again.'); }
      elseif ($act === 'delete') {
        if (!$owner) throw new RuntimeException('Only the owner can permanently delete an account.');
        if (post('confirm', 3) !== 'yes') throw new RuntimeException('Tick the box to confirm.');
        member_delete($x);
        flash('Account and personal data deleted.'); redirect('/admin/members');
      }
      redirect('/admin/members/' . $id);
    } catch (RuntimeException $e) { $err = $e->getMessage(); }
  }
  $roles = roles_of($id);
  $docs = all('SELECT id, label, created FROM documents WHERE user_id = ?', [$id]);
  admin_render('member', compact('x', 'roles', 'docs', 'owner', 'err'), $x['name'] ?: 'Member');
}

/* POPIA deletion: personal data and files go; business and legend profiles are unlinked and hidden;
   the activity log keeps the event but not the email. */
function member_delete(array $x): void {
  foreach (all('SELECT file FROM documents WHERE user_id = ?', [$x['id']]) as $d) drop_file($d['file']);
  foreach (all("SELECT avatar FROM profiles WHERE user_id = ? AND type = 'member'", [$x['id']]) as $pr) drop_file($pr['avatar']);
  foreach (all('SELECT file FROM rights WHERE user_id = ?', [$x['id']]) as $d) drop_file($d['file']);
  q("DELETE FROM profiles WHERE user_id = ? AND type = 'member'", [$x['id']]);
  q("UPDATE profiles SET user_id = NULL, status = 'hidden' WHERE user_id = ?", [$x['id']]);
  q('DELETE FROM users WHERE id = ?', [$x['id']]);
  q("UPDATE activity SET who = 'deleted member' WHERE who = ?", [$x['email']]);
  q("UPDATE enquiries SET name = 'deleted member', email = '', phone = '' WHERE email = ?", [$x['email']]);
  send_mail($x['email'], 'Your Football Connection account has been deleted', "Hello,\n\nAs you asked, we have deleted your Football Connection account and the information linked to it.\n\nThank you for being part of the football family.");
  log_event('account.deleted', 'member #' . $x['id']);
}
