<?php
/* Rights clearance: nothing is released until it is cleared. */
declare(strict_types=1);

function admin_rights_index(array $p): void {
  $u = current_user();
  if (is_post()) {
    $r = one('SELECT r.*, u.email, u.name FROM rights r LEFT JOIN users u ON u.id = r.user_id WHERE r.id = ?', [post_int('id')]);
    if ($r) {
      $st = post('status', 12); if (!in_array($st, ['in_review', 'cleared', 'rejected'], true)) $st = 'in_review';
      $notes = post('notes', 1000);
      update('rights', (int)$r['id'], ['status' => $st, 'reviewer_notes' => $notes, 'reviewed_by' => $u['email'], 'reviewed_at' => now()]);
      if ($r['email'] && $st !== 'in_review') send_mail($r['email'], 'Rights request ' . ($st === 'cleared' ? 'cleared' : 'not cleared') . ': ' . $r['title'], "Sawubona " . first_name((string)$r['name']) . ",\n\nYour rights clearance request \"" . $r['title'] . "\" has been " . ($st === 'cleared' ? 'cleared' : 'declined') . '.' . ($notes ? "\n\nNotes: " . $notes : '') . "\n\n" . url('my/rights'));
      log_event('rights.' . $st, $r['title']); flash('Saved.');
    }
    redirect('/admin/rights');
  }
  $rows = all("SELECT r.*, u.name, u.email FROM rights r LEFT JOIN users u ON u.id = r.user_id ORDER BY CASE r.status WHEN 'submitted' THEN 0 WHEN 'in_review' THEN 1 ELSE 2 END, r.created DESC LIMIT 200");
  admin_render('rights', compact('rows'), 'Rights');
}
