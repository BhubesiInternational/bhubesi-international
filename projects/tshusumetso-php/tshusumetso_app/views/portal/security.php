<?php $on = (bool) $user['totp_enabled_at']; ?>
<div class="p-grid p-grid-2">
  <section class="p-card" id="mfa">
    <h2 class="p-h2">Two-factor sign-in <?= $on ? pill('On', 'good') : pill('Off', $required ? 'bad' : 'neutral') ?></h2>
    <?php if ($on): ?>
      <p>Each sign-in asks for a code from your authenticator app. Switched on <?= e(fmt_date($user['totp_enabled_at'])) ?>.</p>
      <p class="p-muted p-small">Recovery codes left: <strong><?= $codesLeft ?></strong> of 10.</p>
      <form method="post" class="p-inline"><?= csrf_field() ?><input type="hidden" name="action" value="recovery_new">
        <button class="p-btn p-btn-ghost" type="submit" data-confirm="Create new recovery codes? Your old codes stop working.">Create new recovery codes</button></form>
      <?php if (!$required): ?>
        <details class="p-details"><summary>Switch off two-factor sign-in</summary>
          <form method="post" class="p-form"><?= csrf_field() ?><input type="hidden" name="action" value="mfa_off">
            <label class="p-field"><span>Your password</span><input type="password" name="current_password" autocomplete="current-password" required></label>
            <button class="p-btn p-btn-danger" type="submit">Switch off</button></form>
        </details>
      <?php else: ?><p class="p-small p-muted">Your role requires two-factor sign-in.</p><?php endif; ?>
    <?php elseif ($setupSecret): ?>
      <ol class="p-steps-list">
        <li>Open an authenticator app on your phone (Google Authenticator, Microsoft Authenticator, Authy or similar) and add an account.</li>
        <li>Scan this code, or type the key below.
          <div class="p-qr" data-qr="<?= e($setupUri) ?>" aria-label="QR code for your authenticator app"></div>
          <p class="p-small">Key: <code class="p-code"><?= e(format_secret($setupSecret)) ?></code></p></li>
        <li>Enter the 6-digit code the app shows.</li>
      </ol>
      <form method="post" class="p-form p-form-row"><?= csrf_field() ?><input type="hidden" name="action" value="mfa_confirm">
        <label class="p-field"><span>Code</span><input name="code" inputmode="numeric" autocomplete="one-time-code" maxlength="7" required class="p-code-input"></label>
        <button class="p-btn" type="submit">Switch on</button></form>
    <?php else: ?>
      <p><?= $required ? 'Your role requires two-factor sign-in. Set it up now to continue.' : 'Protect your account with a code from your phone each time you sign in.' ?></p>
      <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="mfa_start"><button class="p-btn" type="submit">Set up two-factor sign-in</button></form>
    <?php endif; ?>
  </section>

  <section class="p-card">
    <h2 class="p-h2">Password</h2>
    <form method="post" class="p-form"><?= csrf_field() ?><input type="hidden" name="action" value="password">
      <label class="p-field"><span>Current password</span><input type="password" name="current_password" autocomplete="current-password" required></label>
      <label class="p-field"><span>New password</span><input type="password" name="password" autocomplete="new-password" required minlength="10"><small>At least 10 characters.</small></label>
      <label class="p-field"><span>Repeat the new password</span><input type="password" name="password_confirm" autocomplete="new-password" required minlength="10"></label>
      <button class="p-btn" type="submit">Change password</button>
    </form>
    <p class="p-small p-muted">Signed in as <?= e($user['email']) ?><?= $user['last_login_at'] ? ' · last sign-in ' . e(fmt_date($user['last_login_at'], true)) : '' ?>.</p>
  </section>
</div>

<?php if ($newCodes): ?>
<section class="p-card p-card-accent" id="recovery">
  <h2 class="p-h2">Your recovery codes</h2>
  <p>Each code signs you in once if you lose your phone. Store them somewhere safe, such as a password manager. <strong>They are shown only now.</strong></p>
  <ul class="p-codes"><?php foreach ($newCodes as $c): ?><li><code><?= e($c) ?></code></li><?php endforeach; ?></ul>
  <button class="p-btn p-btn-ghost" type="button" data-copy="<?= e(implode("\n", $newCodes)) ?>">Copy the codes</button>
</section>
<?php endif; ?>
