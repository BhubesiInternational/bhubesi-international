<?php
/* Memorial committee: approve each nomination's relevance and accuracy, honour family wishes,
   and read every message before it is shown. Photos stay private until approval (audit item 5). */
declare(strict_types=1);

const MEMORIAL_STATUSES = ['nominated' => 'Under review', 'approved' => 'Approved and published', 'hidden' => 'Hidden (e.g. at the family’s request)', 'declined' => 'Declined'];

function admin_memorial_index(array $p): void {
  if (is_post() && post('act', 10) === 'msg') {
    $ok = post('decision', 10) === 'approve'; $mid = post_int('mid');
    q("UPDATE memorial_messages SET status = ? WHERE id = ? AND status = 'pending'", [$ok ? 'approved' : 'rejected', $mid]);
    log_event($ok ? 'memorial.message_approved' : 'memorial.message_rejected', '#' . $mid);
    redirect('/admin/memorial?tab=messages');
  }
  $tab = getq('tab', 12); if (!in_array($tab, ['nominations', 'messages', 'families', 'all'], true)) $tab = 'nominations';
  $nm = (int)val("SELECT COUNT(*) FROM memorials WHERE status = 'nominated'");
  $nmsg = (int)val("SELECT COUNT(*) FROM memorial_messages WHERE status = 'pending'");
  $nfam = (int)val("SELECT COUNT(*) FROM enquiries WHERE kind = 'memorial-family' AND status = 'new'");
  $rows = match ($tab) {
    'messages' => all("SELECT x.*, m.name AS mname FROM memorial_messages x JOIN memorials m ON m.id = x.memorial_id WHERE x.status = 'pending' ORDER BY x.created"),
    'families' => all("SELECT * FROM enquiries WHERE kind = 'memorial-family' ORDER BY status = 'new' DESC, created DESC LIMIT 100"),
    'all' => all('SELECT * FROM memorials ORDER BY created DESC'),
    default => all("SELECT * FROM memorials WHERE status = 'nominated' ORDER BY created"),
  };
  admin_render('memorials', compact('tab', 'rows', 'nm', 'nmsg', 'nfam'), 'Memorial committee');
}

function admin_memorial_show(array $p): void {
  $u = current_user(); $id = (int)$p['id'];
  $m = one('SELECT * FROM memorials WHERE id = ?', [$id]); if (!$m) abort(404);
  $err = null;
  if (is_post()) {
    try {
      $passed = post('passed', 10); if ($passed !== '' && !valid_date($passed)) throw new RuntimeException('Check the date they passed.');
      $status = post('status', 12); if (!isset(MEMORIAL_STATUSES[$status])) $status = 'nominated';
      $kind = post('kind', 20); if (!isset(MEMORIAL_KINDS[$kind])) $kind = 'supporter';
      $row = ['name' => post('name', 120) ?: $m['name'], 'kind' => $kind, 'club' => post('club', 80), 'branch' => post('branch', 120), 'born' => post('born', 40), 'passed' => $passed, 'passed_text' => post('passed_text', 160),
        'tribute' => post('tribute', 4000), 'family_ok' => empty($_POST['family_ok']) ? 0 : 1, 'status' => $status, 'decision_note' => post('decision_note', 1000), 'updated' => now()];
      if ($status !== $m['status'] && in_array($status, ['approved', 'declined', 'hidden'], true)) { $row['decided_by'] = decided_by($u); $row['decided_at'] = now(); }
      $photo = $m['photo'];
      if (!empty($_POST['remove_photo'])) { drop_file($photo); $photo = ''; }
      if ($img = store_upload('photo', 'image', 'memorial-' . $row['name'], true, 'memorial')) { drop_file($photo); $photo = $img; }
      // The photo is public only while the tribute is approved.
      $photo = $status === 'approved' ? publish_private_photo($photo) : unpublish_photo($photo);
      $row['photo'] = $photo;
      update('memorials', $id, $row);
      if ($status !== $m['status'] && filter_var($m['submitter_email'], FILTER_VALIDATE_EMAIL) && in_array($status, ['approved', 'declined'], true))
        send_mail($m['submitter_email'], 'Your memorial nomination for ' . $row['name'], $status === 'approved'
          ? "Sawubona " . first_name($m['submitter_name']) . ",\n\nThank you. The memorial committee has approved the tribute to " . $row['name'] . ". It is now in the memorial:\n" . url('memorial/' . $m['slug']) . "\n\nThe family can ask us to change or remove it at any time."
          : "Sawubona " . first_name($m['submitter_name']) . ",\n\nThank you for your nomination of " . $row['name'] . ". The memorial committee was not able to publish it at this time." . ($row['decision_note'] ? "\n\n" . $row['decision_note'] : '') . "\n\nYou can reply to this email to talk to us.");
      log_event('memorial.' . $status, $row['name']); flash('Saved.'); redirect('/admin/memorial/' . $id);
    } catch (RuntimeException $e) { $err = $e->getMessage(); }
  }
  $msgs = (int)val("SELECT COUNT(*) FROM memorial_messages WHERE memorial_id = ? AND status = 'approved'", [$id]);
  admin_render('memorial', compact('m', 'msgs', 'err'), $m['name']);
}

/* A nomination's photo while it is still private: shown to the committee only. */
function admin_memorial_photo(array $p): void {
  $m = one('SELECT name, photo FROM memorials WHERE id = ?', [(int)$p['id']]);
  if (!$m || !$m['photo']) abort(404);
  if (str_starts_with($m['photo'], 'media/')) redirect(media_url($m['photo']));
  require_once APP_DIR . '/handlers/my.php';
  send_private_file($m['photo'], 'memorial-' . slugify($m['name']), false);
}
