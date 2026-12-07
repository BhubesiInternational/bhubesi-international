<section class="page-hero x-contact-hero">
  <div class="wrap">
    <div class="sec-head">
      <p class="eyebrow">Contact</p>
      <h1>Tell us about the project.</h1>
      <p>A few lines on the sector, the location and where the project stands today are enough to start. We reply from Johannesburg, and if it is a fit we will map the route to financial close with you.</p>
    </div>
    <div class="x-reach">
      <a href="/onboarding"><b>Ready to engage?</b><span>Complete the client onboarding form</span></a>
      <a href="/portal"><b>Already a client?</b><span>Sign in to the client portal</span></a>
      <a href="mailto:<?= e(COMPANY['email']) ?>"><b>Prefer email?</b><span><?= e(COMPANY['email']) ?></span></a>
    </div>
  </div>
</section>
<section id="contact">
  <div class="wrap">
    <?= view('website/partials/contact-block') ?>
  </div>
</section>
<?= view('website/partials/faq') ?>
