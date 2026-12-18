<?php
/* Memorial (theme: quiet). Anyone may nominate; the memorial committee (moderators) approves.
   Candles from signed-in members with no words show at once; every message waits for a moderator.
   Families can ask for a tribute to be changed, hidden or removed (decisions Q19-Q23). */
declare(strict_types=1);

const MEMORIAL_GROUPS = ['collective' => 'Remembered together', 'legend' => 'Legends', 'executive' => 'Branch and club executives', 'supporter' => 'Supporters', 'other' => 'Friends of the game'];

function memorial_index(array $p): void {
  $u = current_user(); $error = null; $f = [];
  if (is_post()) {
    $f = $_POST;
    try {
      if (post('website') !== '') throw new RuntimeException('Something went wrong. Please try again.');
      if (!rate_ok('nominate:' . client_ip(), 5, 60)) throw new RuntimeException('Please try again a little later.');
      $name = post('name', 120);
      if (mb_strlen($name) < 3) throw new RuntimeException('Enter the full name of the person you wish to remember.');
      $sname = $u ? $u['name'] : post('submitter_name', 120);
      $semail = $u ? $u['email'] : norm_email(post('submitter_email', 200));
      if (!$u && (mb_strlen($sname) < 2 || !filter_var($semail, FILTER_VALIDATE_EMAIL))) throw new RuntimeException('Add your name and email so the committee can contact you.');
      if (mb_strlen(post('tribute', 3000)) < 20) throw new RuntimeException('Share a few words about them and why they should be remembered.');
      if (empty($_POST['consent'])) throw new RuntimeException('Please confirm the statement about the family.');
      $passed = post('passed', 10);
      if ($passed !== '' && (!valid_date($passed) || $passed > today())) $passed = '';
      $kind = post('kind', 20); if (!isset(MEMORIAL_KINDS[$kind]) || $kind === 'collective') $kind = 'supporter';
      // The photo stays private until the committee approves the tribute (audit item 5).
      $photo = store_upload('photo', 'image', 'memorial-' . $name, true, 'memorial');
      insert('memorials', ['slug' => unique_slug('memorials', $name), 'name' => $name, 'kind' => $kind, 'club' => post('club', 80), 'branch' => post('branch', 120), 'born' => post('born', 40),
        'passed' => $passed, 'passed_text' => post('passed_text', 160), 'tribute' => post('tribute', 3000), 'photo' => $photo ?? '', 'status' => 'nominated',
        'family_ok' => post('family', 10) === 'yes' ? 1 : 0, 'submitted_by' => $u['id'] ?? null, 'submitter_name' => $sname, 'submitter_email' => $semail,
        'submitter_phone' => post('submitter_phone', 20), 'relationship' => post('relationship', 120), 'evidence' => post('evidence', 600), 'created' => now()]);
      notify_staff('Memorial nomination: ' . $name, 'Submitted by ' . $sname . ' (' . (post('relationship', 120) ?: 'relationship not given') . ").\n\nThe committee can review it here: " . url('admin/memorial'), 'moderator');
      if (filter_var($semail, FILTER_VALIDATE_EMAIL)) send_mail($semail, 'Your nomination for ' . $name, "Sawubona " . first_name($sname) . ",\n\nThank you for asking us to remember " . $name . ". The memorial committee will read your nomination with care and may contact you or the family. Nothing is published until it is approved, and the family can ask us to change or remove a tribute at any time.\n\nFootball Connection");
      log_event('memorial.nominated', $name, $semail);
      flash('Thank you. The memorial committee will review your nomination and may contact you. Nothing is published until it is approved.');
      redirect('/memorial#nominate');
    } catch (RuntimeException $e) { $error = $e->getMessage(); http_response_code(422); }
  }
  $groups = [];
  foreach (all("SELECT m.*, (SELECT COUNT(*) FROM memorial_messages x WHERE x.memorial_id = m.id AND x.status = 'approved' AND x.candle = 1) AS candles
                FROM memorials m WHERE m.status = 'approved'
                ORDER BY CASE m.kind WHEN 'collective' THEN 0 WHEN 'legend' THEN 1 WHEN 'executive' THEN 2 ELSE 3 END, m.name") as $m) $groups[$m['kind']][] = $m;
  render('memorial/index', ['groups' => $groups, 'today' => remembrance_today(), 'error' => $error, 'f' => $f],
    ['title' => 'Memorial', 'theme' => 'memorial', 'desc' => 'A quiet place to remember the supporters, legends and executives who walked with us.']);
}

function memorial_show(array $p): void {
  $m = one("SELECT * FROM memorials WHERE slug = ? AND status = 'approved'", [$p['slug']]);
  if (!$m) abort(404);
  $u = current_user(); $error = null; $f = []; $tab = '';
  if (is_post()) {
    $f = $_POST; $act = post('act', 10) === 'family' ? 'family' : 'candle'; $tab = $act;
    try {
      if (post('website') !== '') throw new RuntimeException('Something went wrong. Please try again.');
      if (!rate_ok($act . ':' . client_ip(), $act === 'family' ? 5 : 20, 60)) throw new RuntimeException('Thank you. Please try again a little later.');
      if ($act === 'family') {
        $msg = post('message', 2000);
        $name = $u ? $u['name'] : post('name', 120); $email = $u ? $u['email'] : norm_email(post('email', 200));
        if (mb_strlen($name) < 2 || !filter_var($email, FILTER_VALIDATE_EMAIL)) throw new RuntimeException('Add your name and email so the committee can reach you.');
        if (mb_strlen($msg) < 10) throw new RuntimeException('Tell us what you would like changed, hidden or removed.');
        $want = ['change' => 'Change the tribute', 'hide' => 'Hide it for now', 'remove' => 'Remove it'][post('want', 10)] ?? 'Change the tribute';
        save_enquiry('memorial-family', ['name' => $name, 'email' => $email, 'topic' => $want . ': ' . $m['name'], 'message' => $msg, 'page' => '/memorial/' . $m['slug'], 'relationship' => post('relationship', 120), 'memorial_id' => $m['id']], $u);
        log_event('memorial.family_request', $m['name'] . ' · ' . $want, $email);
        flash('Thank you. The committee will contact you. If you asked us to hide the tribute, we will do so as soon as we have read your message.');
      } else {
        $name = $u ? $u['name'] : post('name', 80);
        if (mb_strlen($name) < 2) throw new RuntimeException('Add your name.');
        $msg = post('message', 600);
        $auto = $u && $msg === '' && $u['status'] === 'active';   // a signed-in candle with no words shows at once
        if ($u && $auto && val("SELECT COUNT(*) FROM memorial_messages WHERE memorial_id = ? AND user_id = ? AND message = '' AND created > ?", [$m['id'], $u['id'], date('c', strtotime('-1 day'))]))
          throw new RuntimeException('You have already lit a candle for ' . first_name($m['name']) . ' today. Thank you.');
        insert('memorial_messages', ['memorial_id' => $m['id'], 'user_id' => $u['id'] ?? null, 'name' => $u ? card_display($u["name"]) : $name, 'message' => $msg, 'candle' => 1,
          'status' => $auto ? 'approved' : 'pending', 'ip' => client_ip(), 'created' => now()]);
        log_event('memorial.candle', $m['name'], $u['email'] ?? 'visitor');
        flash($auto ? 'Your candle is lit.' : 'Thank you. Your candle and message will appear once a moderator has read them.');
      }
      redirect('/memorial/' . $m['slug'] . '#candles');
    } catch (RuntimeException $e) { $error = $e->getMessage(); http_response_code(422); }
  }
  $candles = (int)val("SELECT COUNT(*) FROM memorial_messages WHERE memorial_id = ? AND status = 'approved' AND candle = 1", [$m['id']]);
  $msgs = all("SELECT name, message, created FROM memorial_messages WHERE memorial_id = ? AND status = 'approved' AND message <> '' ORDER BY created DESC LIMIT 100", [$m['id']]);
  $dates = trim(($m['born'] ? $m['born'] . ' – ' : '') . ($m['passed_text'] ?: fdate($m['passed'])));
  render('memorial/show', compact('m', 'candles', 'msgs', 'dates', 'error', 'f', 'tab'),
    ['title' => 'In memory of ' . $m['name'], 'theme' => 'memorial', 'desc' => 'In memory of ' . $m['name'] . '. Light a candle and leave a message.']);
}

/* Public names on messages: first name and surname initial, as on the card. */
function card_display(string $name): string {
  $w = preg_split('/\s+/', trim($name)) ?: [];
  return count($w) > 1 ? $w[0] . ' ' . mb_substr(end($w), 0, 1) . '.' : ($w[0] ?? 'A supporter');
}
