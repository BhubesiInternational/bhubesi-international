<?php $ref = preg_match('/^TSH-\d{6}-[A-Z0-9]{5}$/', query_str('ref', 20)) ? query_str('ref', 20) : ''; ?>
<section class="page-hero">
  <div class="wrap sec-head">
    <p class="eyebrow">Client onboarding</p>
    <h1>Thank you for choosing Tshusumetso.</h1>
    <p>We are pleased to begin working with you and want the start to be simple and well organised.</p>
    <?php if ($ref): ?>
    <p>Your reference number is <b style="font-family:var(--font-mono);color:var(--mint)"><?= e($ref) ?></b>. Please quote it in any correspondence.</p>
    <?php endif; ?>
    <p>We have also emailed you a confirmation. Here is what happens next:</p>
    <ol class="steps-plain">
      <li><b>Review.</b> A Tshusumetso credit analyst reviews your form and may email you a question.</li>
      <li><b>Portal access.</b> Once the analyst confirms your form, you receive an invitation to your private client portal.</li>
      <li><b>Documents.</b> In the portal you sign the NDA and upload your verification documents and proof of validity, such as signed contracts, tender awards and guarantees.</li>
      <li><b>Verification and decision.</b> Your analyst verifies each document and prepares your application for our credit committee. You can follow every step in the portal.</li>
    </ol>
    <p>Please do not email your documents. Upload them in the portal once you have access.</p>
    <p>If anything is unclear, email <a href="mailto:<?= e(COMPANY['email']) ?>"><?= e(COMPANY['email']) ?></a> and we will help you complete it.</p>
    <p class="muted" style="margin-top:28px">Yours sincerely,<br><b style="color:var(--fg)">Princess Ndobe</b><br>Chief Executive Officer, Tshusumetso</p>
    <p><a class="btn btn-ghost" href="/">Back to home</a></p>
  </div>
</section>
