<?php
// Contact details and the enquiry form (home page and contact page). assets/js/main.js sends the form to
// /contact.php and shows the answer; without JavaScript the form posts normally and the page reloads.
?>
<div class="contact">
  <dl class="details" style="margin:0">
    <div><dt>Based in</dt><dd><?= implode('<br>', array_map('e', COMPANY['address_lines'])) ?></dd></div>
    <div><dt>General enquiries</dt><dd><a href="mailto:<?= e(COMPANY['email']) ?>"><?= e(COMPANY['email']) ?></a><br><a href="tel:<?= e(COMPANY['phone']) ?>"><?= e(COMPANY['phone_display']) ?></a></dd></div>
    <?php foreach (TEAM as $p): ?>
    <div><dt><?= e($p['short']) ?>, <?= e($p['role']) ?></dt><dd><a href="mailto:<?= e($p['email']) ?>"><?= e($p['email']) ?></a><br><a href="tel:<?= e($p['phone']) ?>"><?= e($p['phone_display']) ?></a></dd></div>
    <?php endforeach; ?>
    <div><dt>Creative</dt><dd><a href="mailto:<?= e(COMPANY['creative_email']) ?>"><?= e(COMPANY['creative_email']) ?></a></dd></div>
  </dl>
  <form id="enquiry" action="/contact.php" method="post">
    <input type="hidden" name="source_page" value="<?= e(request_path()) ?>">
    <label for="f-name">Your name<input id="f-name" name="name" autocomplete="name" placeholder="Full name" required maxlength="120"></label>
    <label for="f-email">Email<input id="f-email" name="email" type="email" autocomplete="email" placeholder="you@organisation.com" required maxlength="160"></label>
    <label for="f-org">Organisation<input id="f-org" name="organisation" autocomplete="organization" placeholder="Fund, developer or government body" maxlength="160"></label>
    <label for="f-msg">How can we help?<textarea id="f-msg" name="message" placeholder="A few lines on the project, the sector and where it is today" required maxlength="5000"></textarea></label>
    <div class="hp" aria-hidden="true"><label>Leave this empty<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
    <button class="btn btn-primary" type="submit">Send enquiry</button>
    <?php $sent = query_str('sent'); ?>
    <p class="status<?= $sent === 'error' ? ' err' : '' ?>" id="status" role="status" aria-live="polite"><?php
      if ($sent === 'ok') echo 'Thank you. We will be in touch shortly.';
      elseif ($sent === 'error') echo 'Your enquiry could not be sent. Please check the fields and try again, or email ' . e(COMPANY['email']) . '.';
    ?></p>
    <p class="fine">By sending this form you agree to our <a href="/privacy">Privacy Policy</a>.</p>
  </form>
</div>
