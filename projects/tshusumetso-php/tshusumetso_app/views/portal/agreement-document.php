<?php /** One client's agreement, to read or print. Needs $agreement, $client, $text, $back; $staff optional. */
$signed = $agreement['status'] === 'signed'; ?>
<p class="p-noprint"><a href="<?= e($back) ?>">← Back</a> · <button type="button" class="p-link" data-print>Print or save as PDF</button></p>
<?php if (!$signed): ?><div class="p-flash p-flash-info p-noprint">Not yet signed. This is the wording as it stands today for <?= e($client['company_name']) ?>; it is fixed at the moment of signing.</div><?php endif; ?>
<article class="p-card ag-doc">
  <?= agreement_html($text) ?>
  <section class="ag-sign">
    <h3 class="ag-h">Signature</h3>
    <?php if ($signed): ?>
    <dl class="p-dl">
      <div><dt>Signed for the Client by</dt><dd><?= e($agreement['signatory_name']) ?>, <?= e($agreement['signatory_capacity']) ?></dd></div>
      <div><dt>Electronic signature</dt><dd class="p-signature-text"><?= e($agreement['signature']) ?></dd></div>
      <div><dt>Signed on</dt><dd><?= e(fmt_date($agreement['signed_at'], true)) ?> (South African time)</dd></div>
      <div><dt>In force until</dt><dd><?= e(fmt_date($agreement['effective_until'])) ?></dd></div>
      <div><dt>Signatory email</dt><dd><?= e($agreement['signatory_email']) ?></dd></div>
      <?php if (!empty($staff)): ?><div><dt>IP address and browser</dt><dd><?= e($agreement['signer_ip']) ?> · <?= e($agreement['signer_user_agent']) ?></dd></div><?php endif; ?>
      <div class="p-dl-wide"><dt>Fingerprint of the signed text (SHA-256)</dt><dd><code class="p-code p-break"><?= e($agreement['terms_sha256']) ?></code></dd></div>
      <div><dt>Template version</dt><dd><code class="p-code"><?= e($agreement['template_version']) ?></code></dd></div>
    </dl>
    <?php else: ?><p class="p-muted">Awaiting the Client's signature.</p><?php endif; ?>
  </section>
</article>
