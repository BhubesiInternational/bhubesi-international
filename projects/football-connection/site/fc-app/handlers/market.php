<?php
/* Marketplace (theme: the street market). Phase 1 (decision Q9): listings and quote requests only.
   No payments, no fees. Up to 30 listings per business. Verified badge after a BizPortal check. */
declare(strict_types=1);

function market_index(array $p): void {
  $qs = getq('q', 80); $cat = getq('cat', 60);
  $where = "l.status = 'active' AND p.status = 'published' AND p.type = 'business'"; $params = [];
  if ($qs !== '') { $where .= ' AND (l.title LIKE ? OR l.description LIKE ? OR p.display_name LIKE ? OR l.area LIKE ?)'; array_push($params, "%$qs%", "%$qs%", "%$qs%", "%$qs%"); }
  if ($cat !== '' && in_array($cat, LISTING_CATS, true)) { $where .= ' AND l.category = ?'; $params[] = $cat; } else $cat = '';
  $rows = all("SELECT l.*, p.display_name, p.slug, p.verified FROM listings l JOIN profiles p ON p.id = l.profile_id WHERE $where ORDER BY p.verified DESC, l.created DESC LIMIT 120", $params);
  $biz = $qs === '' && $cat === '' ? all("SELECT p.*, (SELECT COUNT(*) FROM listings l WHERE l.profile_id = p.id AND l.status = 'active') AS n FROM profiles p WHERE p.type = 'business' AND p.status = 'published' ORDER BY p.verified DESC, p.views DESC LIMIT 12") : [];
  render('market/index', compact('rows', 'qs', 'cat', 'biz'), ['title' => 'Marketplace', 'theme' => 'market', 'desc' => 'The supporter marketplace: catering, transport, printing, merchandise and more from supporter-owned businesses. Request a quote, free.']);
}

/* A business storefront: profile, listings, a quote form on each listing, open opportunities. */
function market_business(array $p): void {
  $b = one("SELECT p.* FROM profiles p WHERE p.slug = ? AND p.type = 'business'", [$p['slug']]);
  $me = current_user();
  $owner = $me && $b && (int)$b['user_id'] === (int)$me['id'];
  if (!$b || ($b['status'] !== 'published' && !$owner && !is_staff($me))) abort(404);
  if (!$owner && empty($_SESSION['viewed'][$b['id']])) { q('UPDATE profiles SET views = views + 1 WHERE id = ?', [$b['id']]); $_SESSION['viewed'][$b['id']] = 1; }
  if (is_post()) { require_once APP_DIR . '/handlers/people.php'; people_contact_owner($b, $me, '/marketplace/' . $b['slug']); }
  $listings = all("SELECT * FROM listings WHERE profile_id = ? AND status = 'active' ORDER BY created DESC", [$b['id']]);
  $opps = all("SELECT * FROM opportunities WHERE profile_id = ? AND status = 'open' AND (deadline = '' OR deadline >= ?) ORDER BY created DESC", [$b['id'], today()]);
  $err = $_SESSION['form_err'] ?? null; unset($_SESSION['form_err']);
  render('market/business', compact('b', 'me', 'owner', 'listings', 'opps', 'err'), ['title' => $b['display_name'], 'theme' => 'market', 'noindex' => $b['status'] !== 'published', 'desc' => ($b['headline'] ?: 'A supporter-owned business') . ' · on the Football Connection marketplace.']);
}

function market_quote(array $p): void {
  $u = current_user();
  $l = one("SELECT l.*, p.display_name, p.slug, p.user_id AS owner FROM listings l JOIN profiles p ON p.id = l.profile_id WHERE l.id = ? AND l.status = 'active' AND p.status = 'published'", [post_int('lid')]);
  if (!$l) { flash('That listing is no longer available.', 'bad'); redirect('/marketplace'); }
  $back = '/marketplace/' . $l['slug'] . '#l' . $l['id'];
  $msg = post('message', 1500);
  $err = null;
  if ($u['is_minor']) $err = 'Members under 18 cannot request quotes.';
  elseif ((int)$l['owner'] === (int)$u['id']) $err = 'This is your own listing.';
  elseif (mb_strlen($msg) < 10) $err = 'Tell the business what you need: date, quantity and area.';
  elseif (!rate_ok('quote:' . $u['id'], 10, 60)) $err = 'Please wait a while before sending more requests.';
  if ($err) { $_SESSION['form_err'] = $err; redirect($back); }
  $wa = !empty($_POST['share_wa']) ? ($u['whatsapp'] ?: $u['phone']) : '';
  insert('quotes', ['listing_id' => $l['id'], 'from_user' => $u['id'], 'message' => $msg, 'quote_contact' => $wa, 'created' => now()]);
  if ($owner = user_by_id((int)$l['owner'])) send_mail($owner['email'], 'Quote request: ' . $l['title'], $u['name'] . " asked for a quote on Football Connection.\n\n" . $msg . ($wa ? "\n\nThey are happy to be contacted on WhatsApp: " . wa_link($wa) : '') . "\n\nReply to this email to answer them directly. All requests: " . url('my/business'), $u['email']);
  log_event('quote.requested', $l['title']);
  flash('Request sent. ' . $l['display_name'] . ' will reply to your email.');
  redirect($back);
}
