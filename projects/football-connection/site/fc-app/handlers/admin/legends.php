<?php
/* Legends desk (decisions Q12-Q13): Football Connection manages each legend's profile on their behalf.
   A profile is published only after the legend or family approves the text, and that approval is recorded. */
declare(strict_types=1);

const LEGEND_STATUSES = ['draft' => 'Draft (hidden, being prepared)', 'published' => 'Published (approved by legend or family)', 'hidden' => 'Hidden'];

function admin_legends_index(array $p): void {
  if (getq('new', 2) === '1') { admin_legend_form(null); return; }
  $st = getq('s', 12); if (!isset(LEGEND_STATUSES[$st])) $st = '';
  $rows = all("SELECT * FROM profiles WHERE type = 'legend'" . ($st ? ' AND status = ?' : '') . " ORDER BY status = 'published' DESC, display_name", $st ? [$st] : []);
  admin_render('legends', compact('rows', 'st'), 'Legends');
}
function admin_legends_show(array $p): void {
  $l = one("SELECT * FROM profiles WHERE id = ? AND type = 'legend'", [(int)$p['id']]); if (!$l) abort(404);
  admin_legend_form($l);
}
function admin_legend_form(?array $l): void {
  $u = current_user(); $err = null; $id = (int)($l['id'] ?? 0);
  if (is_post()) {
    try {
      $act = post('act', 20);
      if ($act === 'save') {
        $name = post('display_name', 120); if ($name === '') throw new RuntimeException('Enter the legend’s name.');
        $row = ['display_name' => $name, 'nickname' => post('nickname', 80), 'headline' => post('headline', 140), 'position' => post('position', 80), 'years_active' => post('years_active', 80), 'honours' => post('honours', 400), 'club' => post('club', 80), 'bio' => post('bio', 3000), 'research_note' => post('research_note', 2000), 'managed_by_fc' => 1, 'updated' => now()];
        $row['approved_by_subject'] = post('approved_by_subject', 160);
        $want = post('status', 10); if (!isset(LEGEND_STATUSES[$want])) $want = 'draft';
        if ($want === 'published' && $row['approved_by_subject'] === '') throw new RuntimeException('Record who approved the text (the legend or family member, how, and the date) before publishing.');
        if ($want === 'published' && $l && $l['status'] !== 'published' && !is_owner($u) && !is_staff($u, 'editor')) throw new RuntimeException('Not allowed.');
        $row['status'] = $want; $row['verified'] = empty($_POST['verified']) ? 0 : 1;
        if ($img = store_upload('photo', 'image', 'legend-' . $name)) { if ($id) drop_file((string)val('SELECT avatar FROM profiles WHERE id = ?', [$id])); $row['avatar'] = $img; }
        if ($id) update('profiles', $id, $row); else { $row += ['type' => 'legend', 'slug' => unique_slug('profiles', $name), 'created' => now()]; $id = insert('profiles', $row); }
        log_event('legend.saved', $name . ' · ' . $row['status'] . ($row['status'] === 'published' ? ' · approved by ' . $row['approved_by_subject'] : ''));
        flash('Legend profile saved.'); redirect('/admin/legends/' . $id);
      }
      if ($act === 'memorial' && $l) {
        if (val('SELECT 1 FROM memorials WHERE name = ?', [$l['display_name']])) throw new RuntimeException('There is already a memorial entry with this name.');
        $mid = insert('memorials', ['slug' => unique_slug('memorials', $l['display_name']), 'name' => $l['display_name'], 'kind' => 'legend', 'club' => $l['club'], 'tribute' => $l['bio'], 'photo' => '', 'status' => 'nominated', 'submitter_name' => $u['name'], 'submitter_email' => $u['email'], 'relationship' => 'Legends desk', 'created' => now()]);
        log_event('memorial.nominated', $l['display_name']); flash('Sent to the memorial committee as a nomination. Add the date they passed there.');
        redirect(is_staff($u, 'moderator') ? '/admin/memorial/' . $mid : '/admin/legends/' . $id);
      }
    } catch (RuntimeException $e) { $err = $e->getMessage(); }
  }
  $l = $l ?: ['id' => 0, 'display_name' => '', 'nickname' => '', 'headline' => '', 'position' => '', 'years_active' => '', 'honours' => '', 'club' => 'Orlando Pirates', 'bio' => '', 'research_note' => '', 'approved_by_subject' => '', 'status' => 'draft', 'verified' => 0, 'avatar' => '', 'slug' => ''];
  if ($err && is_post()) foreach (['display_name', 'nickname', 'headline', 'position', 'years_active', 'honours', 'club', 'bio', 'research_note', 'approved_by_subject', 'status'] as $k) $l[$k] = post($k, 3000);
  $reps = $l['id'] ? all("SELECT u.name, u.email, r.status, r.detail FROM roles r JOIN users u ON u.id = r.user_id WHERE r.role = 'legend' AND r.profile_id = ?", [$l['id']]) : [];
  admin_render('legend', compact('l', 'reps', 'err'), $l['display_name'] ?: 'New legend');
}
