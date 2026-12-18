<?php
/* Site notice: a one-line banner across the website (never on the memorial pages). */
declare(strict_types=1);

function admin_notice_index(array $p): void {
  $u = current_user(); $err = null;
  $n = setting('notice', []) + ['active' => false, 'text' => '', 'link' => '', 'link_label' => '', 'tone' => 'info', 'updated' => '', 'updated_by' => ''];
  if (is_post()) {
    $text = mb_substr(trim((string)preg_replace('/\s+/', ' ', (string)($_POST['text'] ?? ''))), 0, 240);
    $link = trim((string)($_POST['link'] ?? ''));
    if ($link !== '' && !preg_match('#^(https://[^\s"<>]+|/[A-Za-z0-9/_\-\#?=&]*)$#', $link)) $err = 'Use a full https:// link or a site address such as /events.';
    elseif (!empty($_POST['active']) && $text === '') $err = 'Write the message before switching the banner on.';
    else {
      $tone = post('tone', 5);
      $n = ['active' => !empty($_POST['active']), 'text' => $text, 'link' => $link, 'link_label' => post('link_label', 40), 'tone' => in_array($tone, ['info', 'warn', 'good'], true) ? $tone : 'info', 'updated' => now(), 'updated_by' => $u['email']];
      set_setting('notice', $n); log_event($n['active'] ? 'notice.on' : 'notice.off', $text);
      flash($n['active'] ? 'The banner is live on every page.' : 'Saved. The banner is switched off.'); redirect('/admin/notice');
    }
  }
  admin_render('notice', compact('n', 'err'), 'Site notice');
}
