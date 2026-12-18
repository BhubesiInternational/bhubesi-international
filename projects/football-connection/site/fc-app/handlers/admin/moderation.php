<?php
/* Moderation: remove listings, opportunities, branch posts or public profiles that break the rules. */
declare(strict_types=1);

const MOD_TABS = ['listings' => 'Marketplace', 'opportunities' => 'Opportunities', 'posts' => 'Branch posts', 'profiles' => 'Public profiles', 'quotes' => 'Quote requests'];

function admin_moderation_index(array $p): void {
  require_once APP_DIR . '/handlers/people.php';
  $tab = getq('tab', 20); if (!isset(MOD_TABS[$tab])) $tab = 'listings';
  if (is_post()) {
    $id = post_int('id'); $kind = post('kind', 20); $why = post('why', 200); $restore = post('act', 10) === 'restore';
    match ($kind) {
      'listing' => q('UPDATE listings SET status = ? WHERE id = ?', [$restore ? 'active' : 'removed', $id]),
      'opportunity' => q('UPDATE opportunities SET status = ? WHERE id = ?', [$restore ? 'open' : 'removed', $id]),
      'post' => q('DELETE FROM branch_posts WHERE id = ?', [$id]),
      'profile' => q("UPDATE profiles SET status = ? WHERE id = ? AND type <> 'legend'", [$restore ? 'published' : 'hidden', $id]),
      default => null,
    };
    log_event('moderation.' . ($restore ? 'restore' : 'remove'), $kind . ' #' . $id . ($why ? ' · ' . $why : ''));
    flash('Done.'); redirect('/admin/moderation?tab=' . $tab);
  }
  $rows = match ($tab) {
    'opportunities' => all('SELECT o.*, p.display_name FROM opportunities o JOIN profiles p ON p.id = o.profile_id ORDER BY o.created DESC LIMIT 200'),
    'posts' => all('SELECT x.*, b.name AS bname FROM branch_posts x JOIN branches b ON b.id = x.branch_id ORDER BY x.created DESC LIMIT 200'),
    'profiles' => all("SELECT * FROM profiles WHERE type IN ('member','business','partner') AND status IN ('published','hidden') ORDER BY updated DESC, created DESC LIMIT 200"),
    'quotes' => all('SELECT q.*, p.display_name FROM quotes q JOIN listings l ON l.id = q.listing_id JOIN profiles p ON p.id = l.profile_id ORDER BY q.created DESC LIMIT 200'),
    default => all('SELECT l.*, p.display_name FROM listings l JOIN profiles p ON p.id = l.profile_id ORDER BY l.created DESC LIMIT 200'),
  };
  admin_render('moderation', compact('tab', 'rows'), 'Moderation');
}
function mod_btn(string $kind, int $id, bool $removed, string $tab): string {
  return '<form method="post" action="/admin/moderation?tab=' . h($tab) . '" class="row"' . ($removed ? '' : ' data-confirm="Remove this?"') . '>' . csrf_field() . '<input type="hidden" name="kind" value="' . h($kind) . '"><input type="hidden" name="id" value="' . $id . '">'
    . ($removed ? '<button class="btn small ghost" name="act" value="restore">Restore</button>' : '<input name="why" placeholder="Reason" maxlength="200" class="w220"><button class="btn small ghost red-t" name="act" value="remove">Remove</button>') . '</form>';
}
