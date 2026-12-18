<section class="page-hero"><div class="wrap">
  <p class="crumbs"><a href="/">Home</a> / Join free</p>
  <h1>Join <span>free</span></h1>
  <p class="lede">Sawubona. One free account for every supporter: your digital membership card, your branch, the supporter marketplace and opportunities. We only ask for what we need, and we never show your contact details publicly.</p>
</div></section>
<section class="sect"><div class="wrap">
  <div class="roles" id="roles" aria-label="I am joining as">
    <button type="button" data-v="supporter" aria-pressed="false"><b>Supporter</b><small>Your card and community</small></button>
    <button type="button" data-v="member" aria-pressed="false"><b>Branch member</b><small>Join your branch</small></button>
    <button type="button" data-v="branch_exec" aria-pressed="false"><b>Branch executive</b><small>Run your branch on it</small></button>
    <button type="button" data-v="business" aria-pressed="false"><b>Business</b><small>Get quote requests</small></button>
    <button type="button" data-v="legend" aria-pressed="false"><b>Legend</b><small>Or a family representative</small></button>
    <button type="button" data-v="partner" aria-pressed="false"><b>Partner</b><small>Organisations and sponsors</small></button>
  </div>
  <div class="split2">
    <form method="post" action="/join" class="pform">
      <?= csrf_field() ?><?= hp_field() ?>
      <?= err_box($err) ?>
      <label>I am joining as <small>Everyone starts as a supporter. Other roles are approved after you confirm your email.</small>
        <select name="intent" id="j-role"><?php foreach (ROLE_LABELS as $k => $l): ?><option value="<?= h($k) ?>"<?= sel($k, $v['intent']) ?>><?= h($l) ?></option><?php endforeach; ?></select></label>
      <div class="row2">
        <label>Full name<input id="j-name" name="name" required maxlength="120" autocomplete="name" value="<?= h($v['name']) ?>"></label>
        <label>Email<input type="email" name="email" required autocomplete="email" value="<?= h($v['email']) ?>"></label>
      </div>
      <div class="row2">
        <label>Date of birth <small>You must be 13 or older. Under 18s need a guardian’s permission.</small><input type="date" name="dob" id="dob" required max="<?= today() ?>" value="<?= h($v['dob']) ?>"></label>
        <label>Mobile number <small>Private. Only you and our team can see it.</small><input type="tel" name="phone" autocomplete="tel" maxlength="20" value="<?= h($v['phone']) ?>"></label>
      </div>
      <div class="row2">
        <label>Area or township<input name="city" maxlength="80" placeholder="e.g. Diepkloof, Soweto" value="<?= h($v['city']) ?>"></label>
        <label>Club you support<input name="club" maxlength="80" placeholder="e.g. Orlando Pirates" value="<?= h($v['club']) ?>"></label>
      </div>
      <fieldset id="guardian">
        <legend>Parent or guardian (only if you are under 18)</legend>
        <p class="muted">We will email them to approve your account. Until they do, your account stays private and limited.</p>
        <div class="row2"><label>Their name<input name="g_name" maxlength="120" value="<?= h($v['g_name']) ?>"></label><label>Their email<input type="email" name="g_email" value="<?= h($v['g_email']) ?>"></label></div>
        <label>Their mobile number<input type="tel" name="g_phone" maxlength="20" value="<?= h($v['g_phone']) ?>"></label>
      </fieldset>
      <div class="row2">
        <label>Password <small>At least <?= MIN_PASSWORD_LENGTH ?> characters</small><input type="password" name="pw" required minlength="<?= MIN_PASSWORD_LENGTH ?>" autocomplete="new-password"></label>
        <label>Repeat password<input type="password" name="pw2" required autocomplete="new-password"></label>
      </div>
      <label class="check"><input type="checkbox" name="popia" value="1" required> <span>I agree that Football Connection may keep my details to run my account, as explained in the <a href="/privacy" target="_blank" rel="noopener">privacy notice</a>. My phone number and date of birth are never shown publicly, and I can download or delete my data at any time.</span></label>
      <label class="check"><input type="checkbox" name="updates" value="1"> <span>Email me news about events, opportunities and programmes. (Optional, and you can stop at any time.)</span></label>
      <div class="pactions"><button class="btn">Create my account</button><span class="muted">Already a member? <a href="/sign-in">Sign in</a></span></div>
    </form>
    <aside class="aside">
      <div class="box"><h3>How joining works</h3>
        <ol class="steps">
          <li><b>Create your account</b><span>Free, in two minutes.</span></li>
          <li><b>Confirm your email</b><span>We send you a link.</span></li>
          <li><b>Choose your roles</b><span>Join a branch, list a business, or more.</span></li>
          <li><b>Carry your card</b><span>A digital membership card with a QR code.</span></li>
          <li><b>Follow your journey map</b><span>My space shows your next step for every role you choose, and what is waiting on us.</span></li>
        </ol></div>
      <div class="box"><h3>Who sees what</h3><p class="muted">Your phone number, date of birth and email stay private. Branch executives see only your name and card number. Partners only ever see combined figures, never individuals.</p></div>
    </aside>
  </div>
</div></section>
