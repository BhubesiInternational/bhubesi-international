<?php $isReq = $type === 'request';
$statuses = $isReq ? ['new' => 'New', 'reviewing' => 'Reviewing', 'invited' => 'Invited', 'declined' => 'Declined'] : ['new' => 'New', 'in_progress' => 'In progress', 'closed' => 'Closed'];
$list = fn($json) => implode(', ', json_list($json)); ?>
<p><a href="/portal/inbox<?= $isReq ? '' : '?tab=enquiries' ?>">← Back to the inbox</a></p>
<div class="p-grid p-grid-main">
  <section class="p-card">
    <div class="p-card-head"><h2 class="p-h2"><?= e($isReq ? $item['legal_name'] : $item['name']) ?></h2><code class="p-code"><?= e($item['reference']) ?></code></div>
    <?php if ($isReq): ?>
    <dl class="p-dl">
      <div><dt>Entity type</dt><dd><?= e($item['entity_type']) ?></dd></div>
      <div><dt>Trading name</dt><dd><?= e($item['trading_name'] ?: '—') ?></dd></div>
      <div><dt>Registration / ID no.</dt><dd><?= e($item['reg_number'] ?: '—') ?></dd></div>
      <div><dt>VAT no.</dt><dd><?= e($item['vat_number'] ?: '—') ?></dd></div>
      <div class="p-dl-wide"><dt>Physical address</dt><dd><?= nl2br(e($item['physical_address'])) ?></dd></div>
      <?php if ($item['postal_address']): ?><div class="p-dl-wide"><dt>Postal address</dt><dd><?= nl2br(e($item['postal_address'])) ?></dd></div><?php endif; ?>
      <div><dt>Contact person</dt><dd><?= e($item['contact_person']) ?><?= $item['position'] ? ', ' . e($item['position']) : '' ?></dd></div>
      <div><dt>Email</dt><dd><a href="mailto:<?= e($item['email']) ?>"><?= e($item['email']) ?></a></dd></div>
      <div><dt>Mobile</dt><dd><a href="tel:<?= e(preg_replace('/[^\d+]/', '', $item['mobile'])) ?>"><?= e($item['mobile']) ?></a></dd></div>
      <div><dt>Website</dt><dd><?= e($item['website_url'] ?: '—') ?></dd></div>
      <div><dt>Industry</dt><dd><?= e($item['industry'] ?: '—') ?></dd></div>
      <div><dt>Referred by</dt><dd><?= e($item['referred_by'] ?: '—') ?></dd></div>
      <div class="p-dl-wide"><dt>Services</dt><dd><?= e($list($item['services'])) ?></dd></div>
      <div><dt>Project</dt><dd><?= e($item['project_name']) ?></dd></div>
      <div><dt>Sector</dt><dd><?= e($item['sector']) ?><?= $item['sector_other'] ? ' (' . e($item['sector_other']) . ')' : '' ?></dd></div>
      <div><dt>Stage</dt><dd><?= e($item['project_stage']) ?></dd></div>
      <div><dt>Funding sought</dt><dd><?= $item['funding_amount'] !== '' ? e($item['funding_currency'] . ' ' . $item['funding_amount']) : '—' ?></dd></div>
      <div><dt>Countries</dt><dd><?= e($list($item['countries'])) ?><?= $item['country_other'] ? ', ' . e($item['country_other']) : '' ?></dd></div>
      <div><dt>Funders approached</dt><dd><?= e($item['funders'] ?: '—') ?></dd></div>
      <div><dt>Timeline</dt><dd><?= e($item['timeline'] ?: '—') ?></dd></div>
      <div class="p-dl-wide"><dt>Summary</dt><dd><?= nl2br(e($item['summary'] ?: '—')) ?></dd></div>
      <div class="p-dl-wide"><dt>Documents ready</dt><dd><?= e($list($item['docs_ready']) ?: '—') ?></dd></div>
      <div class="p-dl-wide"><dt>Sign-off</dt><dd><?= e($item['signature_name']) ?> on <?= e(fmt_date($item['signed_date'])) ?> · terms <?= $item['terms_ack'] ? 'accepted' : 'not accepted' ?> · POPIA consent <?= $item['consent'] ? 'given' : 'not given' ?></dd></div>
    </dl>
    <?php else: ?>
    <dl class="p-dl">
      <div><dt>Email</dt><dd><a href="mailto:<?= e($item['email']) ?>"><?= e($item['email']) ?></a></dd></div>
      <div><dt>Organisation</dt><dd><?= e($item['organisation'] ?: '—') ?></dd></div>
      <div><dt>Sent from</dt><dd><?= e($item['source_page'] ?: '—') ?></dd></div>
      <div><dt>Received</dt><dd><?= e(fmt_date($item['created_at'], true)) ?></dd></div>
      <div class="p-dl-wide"><dt>Message</dt><dd><?= nl2br(e($item['message'])) ?></dd></div>
    </dl>
    <?php endif; ?>
  </section>

  <aside>
    <section class="p-card">
      <h2 class="p-h2">Handling</h2>
      <form method="post" class="p-form"><?= csrf_field() ?><input type="hidden" name="action" value="update">
        <label class="p-field"><span>Status</span><select name="status"><?= select_options($statuses, $item['status']) ?></select></label>
        <label class="p-field"><span>Staff notes</span><textarea name="staff_notes" rows="5" maxlength="4000"><?= e($item['staff_notes'] ?? '') ?></textarea><small>Seen only by staff.</small></label>
        <button class="p-btn" type="submit">Save</button>
      </form>
      <?php $by = $isReq ? $item['reviewed_by_email'] : $item['handled_by_email']; if ($by): ?><p class="p-small p-muted">Last handled by <?= e($by) ?>, <?= e(fmt_date($item['updated_at'], true)) ?>.</p><?php endif; ?>
    </section>
    <?php if ($isReq): ?>
    <section class="p-card p-card-accent">
      <h2 class="p-h2">Client portal</h2>
      <?php if ($client): ?>
        <p>Client file: <a href="/portal/clients/<?= (int) $client['id'] ?>"><?= e($client['company_name']) ?></a> <?= stage_pill($client['stage']) ?></p>
      <?php elseif ($existingUser && $existingUser['role'] !== 'client'): ?>
        <p class="p-muted">This email address belongs to a staff account, so it cannot be invited as a client.</p>
      <?php else: ?>
        <p>Open a client file, prefilled from this form, and email <?= e($item['contact_person']) ?> an invitation to the portal.</p>
        <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="invite"><button class="p-btn" type="submit">Invite to the portal</button></form>
      <?php endif; ?>
    </section>
    <?php endif; ?>
  </aside>
</div>
