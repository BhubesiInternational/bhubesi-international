<?php
// The path from first contact to a credit decision, as the onboarding confirmation page describes it.
$steps = [
    ['Tell us about the project', 'Send an enquiry or complete the client onboarding form: who you are, what the project is, where it stands and what funding it needs.'],
    ['Review', 'A Tshusumetso credit analyst reviews your form and may email you a question.'],
    ['Portal access', 'Once the analyst confirms your form, you are invited to your private client portal.'],
    ['Documents', 'In the portal you sign the NDA and upload your verification documents against a clear checklist, such as signed contracts, tender awards and guarantees.'],
    ['Verification and decision', 'Your analyst verifies each document and prepares your application for our credit committee. You follow every step in the portal.'],
];
?>
<section id="process" class="x-process">
  <div class="wrap">
    <div class="sec-head">
      <p class="eyebrow">How an engagement works</p>
      <h2>From first conversation to credit committee</h2>
      <p>A clear sequence, so you always know what happens next and what we need from you.</p>
    </div>
    <ol class="x-steps">
      <?php foreach ($steps as $i => [$title, $text]): ?>
      <li><span class="x-num" aria-hidden="true"><?= sprintf('%02d', $i + 1) ?></span><h3><?= e($title) ?></h3><p><?= e($text) ?></p></li>
      <?php endforeach; ?>
    </ol>
    <div class="cta-row"><a class="btn btn-primary" href="/onboarding">Start client onboarding</a><a class="btn btn-ghost" href="/portal">Existing client? Sign in</a></div>
  </div>
</section>
