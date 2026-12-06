<p class="p-lead">Packs submitted for verification, oldest first. Open a file to review each document.</p>
<?php if (!$clients): echo empty_state('No packs are waiting for verification.'); else: ?>
<div class="p-table-wrap"><table class="p-table">
  <thead><tr><th scope="col">Company</th><th scope="col">Submitted</th><th scope="col">To review</th><th scope="col">Queries</th><th scope="col">Verified</th><th scope="col"></th></tr></thead><tbody>
  <?php foreach ($clients as $c): $ready = $c['docs'] > 0 && (int) $c['verified'] === (int) $c['docs']; ?><tr>
    <td><a href="/portal/clients/<?= (int) $c['id'] ?>#documents"><strong><?= e($c['company_name']) ?></strong></a></td>
    <td><?= e(fmt_date($c['submitted_for_verification_at'])) ?></td>
    <td><?= (int) $c['pending'] ?></td>
    <td><?= (int) $c['rejected'] ?></td>
    <td><?= (int) $c['verified'] ?>/<?= (int) $c['docs'] ?></td>
    <td><?= $ready ? '<a class="p-btn p-btn-sm" href="/portal/clients/' . (int) $c['id'] . '#release">Ready to release</a>' : '' ?></td>
  </tr><?php endforeach; ?>
</tbody></table></div>
<?php endif; ?>
<?php if ($early): ?>
<section class="p-section"><h2 class="p-h2">Uploaded during onboarding</h2>
  <p class="p-small p-muted">Clients still completing onboarding have uploaded these. You can review them early.</p>
  <ul class="p-list"><?php foreach ($early as $d): ?>
    <li><a href="/portal/clients/<?= (int) $d['client_id'] ?>#documents"><strong><?= e($d['company_name']) ?></strong></a> · <?= e($d['title']) ?> <small><?= e($d['category']) ?> · <?= e(fmt_date($d['created_at'])) ?></small></li>
  <?php endforeach; ?></ul>
</section>
<?php endif; ?>
