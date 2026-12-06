<p class="p-lead">Staff with access to the portal. Administrators and credit analysts must use two-factor sign-in.</p>
<div class="p-table-wrap"><table class="p-table">
  <thead><tr><th scope="col">Name</th><th scope="col">Role</th><th scope="col">Status</th><th scope="col">Two-factor</th><th scope="col">Last sign-in</th><th scope="col"><span class="p-sr">Actions</span></th></tr></thead><tbody>
  <?php foreach ($rows as $r): $self = (int) $r['id'] === (int) $user['id']; ?><tr>
    <td><strong><?= e($r['full_name'] ?: '—') ?></strong><?= $self ? ' <span class="p-muted p-small">(you)</span>' : '' ?><small class="p-block p-muted"><?= e($r['email']) ?></small></td>
    <td><?php if ($self): ?><?= e(ROLE_LABELS[$r['role']]) ?><?php else: ?>
      <form method="post" class="p-inline"><?= csrf_field() ?><input type="hidden" name="action" value="role"><input type="hidden" name="user_id" value="<?= (int) $r['id'] ?>">
        <label class="p-sr" for="role-<?= (int) $r['id'] ?>">Role</label>
        <select id="role-<?= (int) $r['id'] ?>" name="role" data-autosubmit><?= select_options(['credit_analyst' => 'Credit analyst', 'admin' => 'Administrator'], $r['role']) ?></select>
        <noscript><button class="p-link" type="submit">Save</button></noscript></form><?php endif; ?></td>
    <td><?= pill(['active' => 'Active', 'invited' => 'Invited', 'disabled' => 'Access off'][$r['status']], ['active' => 'good', 'invited' => 'info', 'disabled' => 'bad'][$r['status']]) ?></td>
    <td><?= $r['totp_enabled_at'] ? pill('On', 'good') : pill('Not set up', 'warn') ?></td>
    <td><?= e(fmt_date($r['last_login_at'], true) ?: '—') ?></td>
    <td class="p-nowrap"><?php if (!$self): ?>
      <?php if ($r['totp_enabled_at']): ?><form method="post" class="p-inline"><?= csrf_field() ?><input type="hidden" name="action" value="reset_mfa"><input type="hidden" name="user_id" value="<?= (int) $r['id'] ?>"><button class="p-link" type="submit" data-confirm="Reset two-factor sign-in for <?= e($r['email']) ?>? They will set it up again at their next sign-in.">Reset 2FA</button></form><?php endif; ?>
      <form method="post" class="p-inline"><?= csrf_field() ?><input type="hidden" name="user_id" value="<?= (int) $r['id'] ?>">
        <?php if ($r['status'] === 'disabled'): ?><input type="hidden" name="action" value="enable"><button class="p-link" type="submit">Restore access</button>
        <?php else: ?><input type="hidden" name="action" value="disable"><button class="p-link p-link-danger" type="submit" data-confirm="Switch off access for <?= e($r['email']) ?>?">Switch off access</button><?php endif; ?></form>
    <?php endif; ?></td>
  </tr><?php endforeach; ?>
</tbody></table></div>
<section class="p-card">
  <h2 class="p-h2">Invite a team member</h2>
  <form method="post" class="p-form p-fields"><?= csrf_field() ?><input type="hidden" name="action" value="invite">
    <label class="p-field"><span>Full name</span><input name="full_name" required maxlength="160"></label>
    <label class="p-field"><span>Email</span><input type="email" name="email" required maxlength="160"></label>
    <label class="p-field"><span>Role</span><select name="role"><?= select_options(['credit_analyst' => 'Credit analyst', 'admin' => 'Administrator'], 'credit_analyst') ?></select></label>
    <div class="p-field p-field-end"><button class="p-btn" type="submit">Send the invitation</button></div>
  </form>
</section>
