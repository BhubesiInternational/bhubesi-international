<?php $s = $stats; $stage = $client['stage']; ?>
<p class="p-lead">Upload the documents that verify the company and the project. Only Tshusumetso staff can open them, and they are deleted from the portal once your pack goes to the credit committee.</p>

<?php if ($editable): ?>
<section class="p-card">
  <h2 class="p-h2">Upload a document</h2>
  <form method="post" action="/portal/documents" enctype="multipart/form-data" class="p-form p-fields">
    <?= csrf_field() ?><input type="hidden" name="action" value="upload">
    <input type="hidden" name="MAX_FILE_SIZE" value="<?= $maxMb * 1048576 ?>">
    <label class="p-field"><span>Category</span><select name="category" required><option value="">Choose…</option><?= select_options(array_combine(DOC_CATEGORIES, DOC_CATEGORIES), '') ?></select></label>
    <label class="p-field"><span>Title <small>(optional)</small></span><input name="title" maxlength="200" placeholder="e.g. CIPC registration certificate"></label>
    <label class="p-field p-span-2"><span>File</span><input type="file" name="file" required accept=".pdf,.png,.jpg,.jpeg,.doc,.docx,.xlsx,.csv" data-max-bytes="<?= $maxMb * 1048576 ?>">
      <small>PDF, PNG, JPG, Word, Excel or CSV, up to <?= $maxMb ?> MB.</small></label>
    <div class="p-span-2"><button class="p-btn" type="submit">Upload</button></div>
  </form>
</section>
<?php endif; ?>

<section class="p-card">
  <div class="p-card-head"><h2 class="p-h2">Your documents</h2><span class="p-small p-muted"><?= $s['documentsTotal'] ?> uploaded · <?= $s['verified'] ?> verified</span></div>
  <?php if (!$documents): ?>
    <?= empty_state($submission ? 'Your documents were deleted from the portal when the pack went to the credit committee (' . $submission['documents_count'] . ' documents).' : 'No documents yet.') ?>
  <?php else: ?>
  <div class="p-table-wrap"><table class="p-table">
    <thead><tr><th scope="col">Document</th><th scope="col">Category</th><th scope="col">Uploaded</th><th scope="col">Status</th><th scope="col"><span class="p-sr">Actions</span></th></tr></thead>
    <tbody>
    <?php foreach ($documents as $d): ?>
      <tr>
        <td><strong><?= e($d['title']) ?></strong><small class="p-block p-muted"><?= e($d['file_name']) ?> · <?= e(human_size((int) $d['file_size'])) ?></small>
          <?php if ($d['status'] === 'rejected' && $d['review_notes']): ?><p class="p-query"><strong>Query:</strong> <?= e($d['review_notes']) ?></p><?php endif; ?></td>
        <td><?= e($d['category']) ?></td>
        <td><?= e(fmt_date($d['created_at'])) ?></td>
        <td><?= doc_pill($d['status']) ?></td>
        <td><?php if ($editable && $d['status'] !== 'verified'): ?>
          <form method="post" action="/portal/documents"><?= csrf_field() ?><input type="hidden" name="action" value="remove"><input type="hidden" name="document_id" value="<?= (int) $d['id'] ?>">
            <button class="p-link p-link-danger" type="submit" data-confirm="Remove “<?= e($d['title']) ?>”?">Remove</button></form>
        <?php endif; ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php endif; ?>
</section>

<?php if ($stage === 'onboarding'): ?>
<section class="p-card p-card-accent">
  <h2 class="p-h2">Submit for verification</h2>
  <p>When everything is in, submit the pack. Your credit analyst then checks each document.</p>
  <ul class="p-checklist">
    <li class="<?= $s['onboardingSubmitted'] ? 'is-done' : '' ?>">Onboarding pack submitted <a href="/portal/onboarding?step=review" class="p-small">Open</a></li>
    <li class="<?= $s['ndaSigned'] ? 'is-done' : '' ?>">Mutual non-disclosure agreement signed</li>
    <li class="<?= $s['ncSigned'] ? 'is-done' : '' ?>">Non-circumvention agreement signed</li>
    <li class="<?= $s['documentsTotal'] > 0 ? 'is-done' : '' ?>">At least one document uploaded</li>
  </ul>
  <form method="post" action="/portal/documents"><?= csrf_field() ?><input type="hidden" name="action" value="submit">
    <button class="p-btn" type="submit" <?= $s['readyForVerification'] ? '' : 'disabled' ?> data-confirm="Submit the pack for verification? You can still add documents while it is being verified.">Submit for verification</button></form>
</section>
<?php elseif ($stage === 'verification'): ?>
  <div class="p-flash p-flash-info">Your pack is being verified<?= $client['submitted_for_verification_at'] ? ' (submitted ' . e(fmt_date($client['submitted_for_verification_at'])) . ')' : '' ?>. You can still add documents or replace any with a query.</div>
<?php endif; ?>
