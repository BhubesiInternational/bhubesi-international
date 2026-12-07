<?php $s = $stats; $stage = $client['stage']; $cid = (int) $client['id'];
$canReview = in_array($stage, ['onboarding', 'verification'], true); ?>
<p><a href="/portal/clients">← All clients</a> · <a href="/portal/clients/<?= (int) $client['id'] ?>/journey">Data journey</a></p>
<div class="p-file-head">
  <?= stage_pill($stage) ?>
  <?php if (is_closed($client)): ?><?= pill('Closed: ' . (CLOSE_OUTCOMES[$client['closed_outcome']] ?? ''), 'neutral') ?><?php endif; ?>
  <span><?= e($client['client_user_email']) ?> · <?= $portalUser ? (['active' => 'joined the portal', 'invited' => 'invitation sent, not yet joined', 'disabled' => 'access switched off'][$portalUser['status']]) : 'no portal login' ?><?= $portalUser && $portalUser['last_login_at'] ? ' · last sign-in ' . e(fmt_date($portalUser['last_login_at'], true)) : '' ?></span>
  <?php if ($request): ?><a href="/portal/inbox/request/<?= (int) $request['id'] ?>">Website request <?= e($request['reference']) ?></a><?php endif; ?>
  <?php if (!$portalUser || $portalUser['status'] === 'invited'): ?>
    <form method="post" class="p-inline"><?= csrf_field() ?><input type="hidden" name="action" value="reinvite"><button class="p-link" type="submit">Send the invitation again</button></form>
  <?php endif; ?>
</div>

<div class="p-stats">
  <div class="p-stat"><span>Onboarding pack</span><strong class="p-stat-text"><?= $s['onboardingSubmitted'] ? 'Submitted' : 'Draft' ?></strong></div>
  <div class="p-stat"><span>Agreements signed</span><strong><?= (int) $s['ndaSigned'] + (int) $s['ncSigned'] ?>/2</strong></div>
  <div class="p-stat"><span>Documents verified</span><strong><?= $s['verified'] ?>/<?= $s['documentsTotal'] ?></strong></div>
  <div class="p-stat"><span>Checkpoints complete</span><strong><?= $s['gatesComplete'] ?>/8</strong></div>
</div>

<?php if ($stage === 'verification'): ?>
<section class="p-card p-card-accent" id="release">
  <h2 class="p-h2">Release to the credit committee</h2>
  <?php if ($s['allVerified'] && $s['onboardingSubmitted'] && $s['agreementsSigned']): ?>
    <p>Everything is verified. Releasing creates the committee submission and <strong>permanently deletes the <?= $s['documentsTotal'] ?> uploaded files</strong> from the portal; a list of what was considered is kept.</p>
    <form method="post" class="p-form"><?= csrf_field() ?><input type="hidden" name="action" value="release">
      <label class="p-check"><input type="checkbox" name="confirm" value="yes" required> I understand the documents will be deleted.</label>
      <button class="p-btn" type="submit">Release to the committee</button></form>
  <?php else: ?>
    <p class="p-muted">Available once the pack is submitted, both agreements are signed and every document is verified. Still to review: <?= $s['pending'] ?> · queries open: <?= $s['rejected'] ?>.</p>
  <?php endif; ?>
</section>
<?php elseif ($submission): ?>
  <div class="p-flash p-flash-info">At the committee as <a href="/portal/committee?show=all"><?= e($submission['reference']) ?></a> · <?= DECISION_LABELS[$submission['status']] ?><?= $submission['decision_notes'] ? ' · ' . e($submission['decision_notes']) : '' ?></div>
<?php endif; ?>

<section class="p-section" id="documents">
  <h2 class="p-h2">Documents</h2>
  <?php if (!$documents): echo empty_state($submission ? 'Documents were deleted on release to the committee (' . $submission['documents_count'] . ' considered).' : 'The client has not uploaded any documents yet.'); else: ?>
  <div class="p-doc-list">
  <?php foreach ($documents as $d): ?>
    <article class="p-card p-doc">
      <div class="p-card-head">
        <div><strong><?= e($d['title']) ?></strong> <?= doc_pill($d['status']) ?>
          <small class="p-block p-muted"><?= e($d['category']) ?> · <?= e($d['file_name']) ?> · <?= e(human_size((int) $d['file_size'])) ?> · uploaded <?= e(fmt_date($d['created_at'], true)) ?></small></div>
        <span class="p-doc-open"><a class="p-btn p-btn-ghost p-btn-sm" href="/portal/files/<?= (int) $d['id'] ?>" target="_blank" rel="noopener">Open</a> <a class="p-small" href="/portal/files/<?= (int) $d['id'] ?>?download=1">Download</a></span>
      </div>
      <?php if ($d['reviewed_at']): ?><p class="p-small p-muted">Reviewed by <?= e($d['reviewer_email']) ?>, <?= e(fmt_date($d['reviewed_at'], true)) ?><?= $d['review_notes'] ? ': ' . e($d['review_notes']) : '' ?></p><?php endif; ?>
      <?php if ($canReview): ?>
      <form method="post" class="p-form p-form-row"><?= csrf_field() ?><input type="hidden" name="action" value="review"><input type="hidden" name="document_id" value="<?= (int) $d['id'] ?>">
        <label class="p-field p-field-sm"><span>Review</span><select name="status"><?= select_options(['verified' => 'Verified', 'rejected' => 'Raise a query', 'pending' => 'Back to the queue'], $d['status'] === 'pending' ? 'verified' : $d['status']) ?></select></label>
        <label class="p-field p-grow"><span>Note to the client <small>(required for a query)</small></span><input name="notes" value="<?= e($d['review_notes'] ?? '') ?>" maxlength="2000"></label>
        <button class="p-btn" type="submit">Save</button>
      </form>
      <?php endif; ?>
    </article>
  <?php endforeach; ?>
  </div>
  <p class="p-small p-muted">Opening a document is recorded in the activity log. Files are stored as uploaded, with a SHA-256 fingerprint.</p>
  <?php endif; ?>
</section>

<section class="p-section" id="agreements"><h2 class="p-h2">Agreements</h2>
  <?= view('portal/partials/agreements', ['agreements' => $agreements, 'client' => $client, 'user' => $user, 'data' => $onboarding['data'] ?? null]) ?>
</section>

<section class="p-section"><h2 class="p-h2">Onboarding pack <?= $onboarding ? ($s['onboardingSubmitted'] ? pill('Submitted ' . fmt_date($onboarding['submitted_at']), 'good') : pill('Draft', 'neutral')) : '' ?></h2>
  <div class="p-card"><?= $onboarding ? view('portal/partials/pack', ['data' => array_replace(blank_onboarding(), $onboarding['data'])]) : empty_state('The client has not started the pack.') ?></div>
</section>

<section class="p-section" id="gates"><h2 class="p-h2">Checkpoints</h2>
  <?= view('portal/gates', ['client' => $client, 'editable' => true, 'action' => '/portal/clients/' . $cid]) ?>
</section>

<div class="p-grid p-grid-2">
  <section class="p-card"><h2 class="p-h2">File details</h2>
    <form method="post" class="p-form"><?= csrf_field() ?><input type="hidden" name="action" value="details">
      <label class="p-field"><span>Company name</span><input name="company_name" value="<?= e($client['company_name']) ?>" required maxlength="200"></label>
      <label class="p-field"><span>Registration number</span><input name="registration_number" value="<?= e($client['registration_number']) ?>" maxlength="80"></label>
      <button class="p-btn p-btn-ghost" type="submit">Save</button></form>
    <p class="p-small p-muted">Opened <?= e(fmt_date($client['created_at'])) ?><?= $client['self_registered'] ? ' (self-registered)' : '' ?>.</p>
  </section>
  <section class="p-card" id="retention"><h2 class="p-h2">Close and delete</h2>
    <p class="p-small p-muted">A client file is kept until the capital is deployed or rejected and all parties are satisfied. Then close the engagement; an administrator deletes the file.</p>
    <?php if (!is_closed($client)): ?>
    <form method="post" class="p-form"><?= csrf_field() ?><input type="hidden" name="action" value="close">
      <label class="p-field"><span>Outcome</span><select name="outcome" required><option value="">Choose…</option><?php foreach (CLOSE_OUTCOMES as $k => $label): ?><option value="<?= e($k) ?>"><?= e($label) ?></option><?php endforeach; ?></select></label>
      <label class="p-field"><span>Note <small>(optional)</small></span><input name="note" maxlength="300"></label>
      <label class="p-check"><input type="checkbox" name="settled" value="yes" required> All parties are satisfied and nothing is outstanding.</label>
      <button class="p-btn p-btn-ghost" type="submit" data-confirm="Close this engagement? The client will be told their file is to be deleted.">Close the engagement</button></form>
    <?php else: ?>
    <p>Closed on <?= e(fmt_date($client['closed_at'])) ?> by <?= e($client['closed_by_email']) ?>: <strong><?= e(CLOSE_OUTCOMES[$client['closed_outcome']] ?? '') ?></strong>.</p>
    <?php if ($user['role'] === 'admin'): ?>
    <p class="p-small">Before deleting, download anything Tshusumetso must keep, for example a <a href="/portal/clients/<?= $cid ?>/agreements/mutual_nda">signed agreement</a> whose confidentiality period is still running.</p>
    <form method="post" class="p-form"><?= csrf_field() ?><input type="hidden" name="action" value="delete">
      <label class="p-field"><span>Type the company name to confirm: <?= e($client['company_name']) ?></span><input name="confirm_name" required maxlength="200" autocomplete="off"></label>
      <button class="p-btn p-btn-danger" type="submit" data-confirm="Delete this client file permanently? This cannot be undone.">Delete the file permanently</button></form>
    <form method="post" class="p-inline"><?= csrf_field() ?><input type="hidden" name="action" value="reopen"><button class="p-link" type="submit">Reopen the engagement</button></form>
    <?php else: ?><p class="p-small p-muted">An administrator can now delete the file.</p><?php endif; ?>
    <?php endif; ?>
  </section>
  <section class="p-card"><h2 class="p-h2">Activity</h2>
    <?php if (!$activity): echo empty_state('Nothing yet.'); else: ?>
    <ul class="p-feed"><?php foreach ($activity as $a): ?><li><strong><?= e($a['action']) ?></strong><?= $a['detail'] !== '' ? ' · ' . e($a['detail']) : '' ?><small><?= e($a['actor_name'] ?: $a['actor_email']) ?><?= $a['actor_role'] ? ' (' . e(ROLE_LABELS[$a['actor_role']] ?? $a['actor_role']) . ')' : '' ?> · <?= e(fmt_date($a['created_at'], true)) ?></small></li><?php endforeach; ?></ul>
    <?php endif; ?>
  </section>
</div>
