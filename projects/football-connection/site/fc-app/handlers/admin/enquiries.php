<?php
/* Enquiries inbox: every website form and request dialog lands here before it is emailed.
   Each kind belongs to a desk (ENQUIRY_KINDS); team members see their desk's enquiries, the owner sees all. */
declare(strict_types=1);

function enquiry_kinds_for(array $u): array {
  if (is_owner($u)) return array_keys(ENQUIRY_KINDS);
  return array_keys(array_filter(ENQUIRY_KINDS, fn($k) => $k[1] === $u['staff_role']));
}

function admin_enquiries_index(array $p): void {
  $u = current_user(); $kinds = enquiry_kinds_for($u);
  $st = getq('s', 8); if (!in_array($st, ['new', 'open', 'closed', 'all'], true)) $st = 'new';
  $k = getq('k', 30); if ($k !== '' && !in_array($k, $kinds, true)) $k = '';
  $where = 'kind IN (' . implode(',', array_fill(0, max(1, count($kinds)), '?')) . ')'; $a = $kinds ?: [''];
  if ($st !== 'all') { $where .= ' AND status = ?'; $a[] = $st; }
  if ($k !== '') { $where .= ' AND kind = ?'; $a[] = $k; }
  $rows = $kinds ? all("SELECT * FROM enquiries WHERE $where ORDER BY created DESC LIMIT 300", $a) : [];
  admin_render('enquiries', compact('rows', 'st', 'k', 'kinds'), 'Enquiries');
}

function admin_enquiries_show(array $p): void {
  $u = current_user();
  $e = one('SELECT * FROM enquiries WHERE id = ?', [(int)$p['id']]);
  if (!$e || !in_array($e['kind'], enquiry_kinds_for($u), true)) abort(404);
  if (is_post()) {
    $st = post('status', 8); if (!in_array($st, ['new', 'open', 'closed'], true)) $st = 'open';
    update('enquiries', (int)$e['id'], ['status' => $st, 'notes' => post('notes', 4000), 'handled_by' => $u['email'], 'updated' => now()]);
    log_event('enquiry.' . $st, 'FC-E' . str_pad((string)$e['id'], 5, '0', STR_PAD_LEFT));
    flash('Saved.'); redirect('/admin/enquiries/' . $e['id']);
  }
  if ($e['status'] === 'new') { update('enquiries', (int)$e['id'], ['status' => 'open', 'handled_by' => $u['email'], 'updated' => now()]); $e['status'] = 'open'; }
  $fields = json_decode($e['fields'] ?: '{}', true) ?: [];
  $memorial = isset($fields['memorial_id']) ? one('SELECT id, name, status FROM memorials WHERE id = ?', [(int)$fields['memorial_id']]) : null;
  admin_render('enquiry', compact('e', 'fields', 'memorial'), 'Enquiry');
}
