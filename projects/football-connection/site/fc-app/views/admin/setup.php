<div class="auth-card"><img src="/assets/img/logo.png" alt="Football Connection" width="92" height="64">
  <h1>Set up Football Connection</h1>
  <p class="sub">The platform is governed by <b><?= h(OWNER_EMAIL) ?></b>. Only that inbox can create the owner account.</p>
  <?php if ($err): ?><div class="flash bad"><?= h($err) ?></div><?php endif; ?>
  <?php if ($sent && !$err): ?><div class="flash ok">If the server can send mail, a setup link is on its way to <?= h(OWNER_EMAIL) ?>. It works once and expires in 60 minutes. Check spam too.</div>
  <?php else: ?><form method="post"><?= csrf_field() ?><input type="hidden" name="mode" value="email"><button class="btn wide">Email a setup link to <?= h(OWNER_EMAIL) ?></button></form><?php endif; ?>
  <?php if (strlen(SETUP_CODE) >= 20): ?>
  <details class="alt"><summary>Use the setup code instead</summary>
    <form method="post" class="stack"><?= csrf_field() ?><input type="hidden" name="mode" value="code">
      <label>Setup code<input name="code" type="password" required autocomplete="off"></label>
      <label>Your name<input name="name" maxlength="120"></label>
      <label>Owner password<input name="pw" type="password" required minlength="<?= MIN_PASSWORD_LENGTH ?>" autocomplete="new-password"></label>
      <label>Repeat password<input name="pw2" type="password" required autocomplete="new-password"></label>
      <button class="btn wide">Create owner account</button></form></details>
  <?php endif; ?>
</div>
