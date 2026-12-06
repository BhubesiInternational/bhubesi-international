<form method="get" class="p-filter">
  <label class="p-field p-grow"><span>Search</span><input type="search" name="q" value="<?= e($q) ?>" placeholder="Company, email or registration number"></label>
  <label class="p-field p-field-sm"><span>Stage</span><select name="stage"><option value="">All</option><?= select_options(STAGE_LABELS, $stage) ?></select></label>
  <button class="p-btn p-btn-ghost" type="submit">Filter</button>
</form>
<?php if (!$rows): echo empty_state($q || $stage ? 'No client files match.' : 'No client files yet. Invite a client from the website inbox, or open a file below.'); else: ?>
<div class="p-table-wrap"><table class="p-table">
  <thead><tr><th scope="col">Company</th><th scope="col">Portal login</th><th scope="col">Stage</th><th scope="col">Documents</th><th scope="col">Updated</th></tr></thead><tbody>
  <?php foreach ($rows as $c): ?><tr>
    <td><a href="/portal/clients/<?= (int) $c['id'] ?>"><strong><?= e($c['company_name']) ?></strong></a><?php if ($c['registration_number']): ?><small class="p-block p-muted"><?= e($c['registration_number']) ?></small><?php endif; ?></td>
    <td><?= e($c['client_user_email']) ?><small class="p-block p-muted"><?= ['active' => 'Joined', 'invited' => 'Invitation sent', 'disabled' => 'Access off'][$c['user_status'] ?? ''] ?? 'No login yet' ?></small></td>
    <td><?= stage_pill($c['stage']) ?></td>
    <td><?= (int) $c['docs_verified'] ?>/<?= (int) $c['docs'] ?> verified</td>
    <td><?= e(fmt_date($c['updated_at'])) ?></td>
  </tr><?php endforeach; ?>
</tbody></table></div>
<?php endif; ?>
<details class="p-card p-details">
  <summary class="p-h2">Open a client file and invite the client</summary>
  <p class="p-small p-muted">For a client who did not use the website form. They receive an email to set their password.</p>
  <form method="post" class="p-form p-fields"><?= csrf_field() ?>
    <label class="p-field"><span>Company</span><input name="company_name" required maxlength="200"></label>
    <label class="p-field"><span>Contact person</span><input name="contact_name" required maxlength="160"></label>
    <label class="p-field p-span-2"><span>Contact email (their portal login)</span><input type="email" name="email" required maxlength="160"></label>
    <div class="p-span-2"><button class="p-btn" type="submit">Open the file and send the invitation</button></div>
  </form>
</details>
