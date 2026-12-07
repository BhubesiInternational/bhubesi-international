<section id="faq" class="x-faq">
  <div class="wrap">
    <div class="sec-head"><p class="eyebrow">Questions</p><h2>Before you get in touch</h2></div>
    <div class="x-qa">
      <?php foreach (site_faq() as [$q, $a]): ?>
      <details><summary><?= e($q) ?></summary><p><?= e($a) ?></p></details>
      <?php endforeach; ?>
    </div>
    <p class="fine">Something else? Email <a href="mailto:<?= e(COMPANY['email']) ?>"><?= e(COMPANY['email']) ?></a> or see our <a href="/privacy">Privacy Policy</a> and <a href="/terms">Terms of Use</a>.</p>
  </div>
</section>
