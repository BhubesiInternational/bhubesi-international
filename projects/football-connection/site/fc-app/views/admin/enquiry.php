<?php $ref = 'FC-E' . str_pad((string)$e['id'], 5, '0', STR_PAD_LEFT); ?>
<p class="crumbs"><a href="/admin/enquiries">Enquiries</a> / <?= $ref ?></p>
<h1><?= h(ENQUIRY_KINDS[$e['kind']][0] ?? 'Enquiry') ?> <?= badge($e['status']) ?></h1>
<div class="split">
<div class="card"><div class="table"><table class="kv"><tbody>
  <tr><td>Reference</td><td><?= $ref ?></td></tr>
  <tr><td>From</td><td><?= h($e['name']) ?><br><a href="mailto:<?= h($e['email']) ?>?subject=<?= rawurlencode('Re: ' . $ref . ' ' . ($e['topic'] ?: 'Football Connection')) ?>"><?= h($e['email']) ?></a><?= $e['phone'] ? '<br>' . h($e['phone']) . ' · <a href="' . h(wa_link($e['phone'])) . '" target="_blank" rel="noopener">WhatsApp</a>' : '' ?></td></tr>
  <?php if ($e['organisation']): ?><tr><td>Organisation</td><td><?= h($e['organisation']) ?></td></tr><?php endif; ?>
  <tr><td>Subject</td><td><?= h($e['topic']) ?></td></tr>
  <?php foreach ($fields as $k => $v): if ($k === 'memorial_id') continue; ?><tr><td><?= h(ucfirst(str_replace('_', ' ', (string)$k))) ?></td><td><?= h((string)$v) ?></td></tr><?php endforeach; ?>
  <tr><td>Sent from</td><td><?= h($e['page']) ?></td></tr>
  <tr><td>Received</td><td><?= h(when($e['created'])) ?> · consent recorded</td></tr>
  <?php if ($e['user_id']): ?><tr><td>Member</td><td><?= is_staff($user, 'moderator') ? '<a href="/admin/members/' . (int)$e['user_id'] . '">Open member</a>' : 'Signed in' ?></td></tr><?php endif; ?>
</tbody></table></div>
<h2 class="mt24">Message</h2><div class="pre"><?= h($e['message']) ?></div>
<?php if ($memorial): ?><p class="mt12"><b>Tribute:</b> <a href="/admin/memorial/<?= (int)$memorial['id'] ?>"><?= h($memorial['name']) ?></a> <?= badge($memorial['status']) ?></p><?php endif; ?>
</div>
<form method="post" class="card form"><?= csrf_field() ?><h2>Handling</h2>
  <label>Status<select name="status"><?php foreach (['new' => 'New', 'open' => 'Open (being handled)', 'closed' => 'Closed'] as $k => $l): ?><option value="<?= $k ?>"<?= sel($k, $e['status']) ?>><?= $l ?></option><?php endforeach; ?></select></label>
  <label>Notes <small>Private to the team</small><textarea name="notes" rows="6" maxlength="4000"><?= h($e['notes']) ?></textarea></label>
  <button class="btn">Save</button>
  <p class="fine"><?= $e['handled_by'] ? 'Last handled by ' . h($e['handled_by']) . ', ' . h(when($e['updated'] ?: null)) : '' ?></p>
</form>
</div>
