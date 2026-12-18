<h1>Updates</h1>
<p class="lede">The Facebook page timeline shows live on the home and Updates pages by itself. Use this page to <b>pin</b> a particular post, video or reel to the page where it belongs: an event, a programme, a branch or a legend.</p>
<?= $err ? '<div class="flash bad">' . h($err) . '</div>' : '' ?>
<form method="post" class="card form"><?= csrf_field() ?><input type="hidden" name="act" value="add"><h2>Pin a Facebook post</h2>
  <label>Facebook link <small>Open the post on Facebook and copy the address from the browser bar. Share links (facebook.com/share/…) cannot be embedded.</small><input name="url" required maxlength="600" placeholder="https://www.facebook.com/…/posts/…" value="<?= h($f['url'] ?? '') ?>"></label>
  <div class="grid2">
    <label>Short title <small>Optional, shown above it</small><input name="title" maxlength="140" value="<?= h($f['title'] ?? '') ?>"></label>
    <label>Show it on<select name="placement" id="pinPlace"><?php foreach (PIN_PLACES as $k => $l): ?><option value="<?= $k ?>"<?= sel($k, $f['placement'] ?? 'updates') ?>><?= h($l) ?></option><?php endforeach; ?></select></label>
    <label>Branch <small>When “A branch page”</small><select name="branch_id"><option value="0">—</option><?php foreach ($branches as $b): ?><option value="<?= (int)$b['id'] ?>"><?= h($b['name']) ?></option><?php endforeach; ?></select></label>
    <label>Legend <small>When “A legend’s page” (published legends only)</small><select name="legend_id"><option value="0">—</option><?php foreach ($legends as $l): ?><option value="<?= (int)$l['id'] ?>"><?= h($l['display_name']) ?></option><?php endforeach; ?></select></label>
  </div>
  <div class="row"><button class="btn">Pin it</button></div>
  <p class="fine">A Facebook <b>video</b> for the gallery? Add it in Videos instead, choosing “YouTube or Facebook link”, so it plays in the gallery player.</p>
</form>
<div class="card"><h2>Pinned now</h2><div class="table"><table><thead><tr><th>Post</th><th>Shows on</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr>
  <td><a href="<?= h($r['url']) ?>" target="_blank" rel="noopener"><?= h($r['title'] ?: excerpt($r['url'], 60)) ?></a><br><small><?= $r['kind'] === 'video' ? 'Video' : 'Post' ?> · <?= h(when($r['created'], false)) ?></small></td>
  <td><?= h(PIN_PLACES[$r['placement']] ?? $r['placement']) ?><?= $r['bname'] ? ': ' . h($r['bname']) : '' ?><?= $r['lname'] ? ': ' . h($r['lname']) : '' ?></td>
  <td><?= badge($r['published'] ? 'published' : 'hidden') ?></td>
  <td class="acts"><?= action_btn('top', 'Move to top', ['id' => $r['id']]) ?><?= action_btn('toggle', $r['published'] ? 'Hide' : 'Show', ['id' => $r['id']]) ?><?= action_btn('delete', 'Remove', ['id' => $r['id']], 'small ghost red-t', 'Remove this pin? The post stays on Facebook.') ?></td></tr>
<?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="4">Nothing pinned yet.</td></tr><?php endif; ?>
</tbody></table></div></div>
