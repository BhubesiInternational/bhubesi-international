<?php /** One client's data journey. Built only from this client's records. */
$isStaff = is_staff($user); ?>
<?php if (!empty($back)): ?><p class="p-noprint"><a href="<?= e($back) ?>">← Back to the client file</a></p><?php endif; ?>
<p class="p-lead"><?= $isStaff ? 'What the portal holds about ' . e($client['company_name']) . ', where it is and everything that has happened to it.' : 'What we hold about ' . e($client['company_name']) . ', where it is kept, who can see it, and every step it has been through. This page shows your file only.' ?></p>

<section class="p-section">
  <h2 class="p-h2">Journey map</h2>
  <ol class="jm-map">
  <?php foreach ($stages as $i => $st): ?>
    <li class="jm-<?= e($st['state']) ?>">
      <span class="jm-marker" aria-hidden="true"><?= $st['state'] === 'done' ? '✓' : $i + 1 ?></span>
      <div><strong><?= e($st['label']) ?></strong>
        <span class="jm-date"><?= $st['state'] === 'done' && $st['date'] ? e(fmt_date($st['date'])) : ($st['state'] === 'current' ? 'Now' : 'Not yet') ?></span>
        <p><?= e($st['text']) ?></p></div>
    </li>
  <?php endforeach; ?>
  </ol>
</section>

<section class="p-section">
  <h2 class="p-h2">What is held, where, and who can see it</h2>
  <div class="p-table-wrap"><table class="p-table">
    <thead><tr><th scope="col">Information</th><th scope="col">Status</th><th scope="col">Where it is kept</th><th scope="col">Who can see it</th><th scope="col">What happens to it</th></tr></thead>
    <tbody><?php foreach ($holdings as [$what, $status, $where, $who, $next]): ?>
      <tr><th scope="row"><?= e($what) ?></th><td><?= e($status) ?></td><td><?= e($where) ?></td><td><?= e($who) ?></td><td><?= e($next) ?></td></tr>
    <?php endforeach; ?></tbody>
  </table></div>
  <p class="p-small p-muted">All of it is protected under the Protection of Personal Information Act. <?= $isStaff ? '' : 'To correct or delete information, or for any question about it, email <a href="mailto:' . e(COMPANY['email']) . '">' . e(COMPANY['email']) . '</a>.' ?></p>
  <p class="p-noprint"><a class="p-btn p-btn-ghost" href="<?= e($exportUrl) ?>">Download a copy of this information (JSON)</a> <button type="button" class="p-btn p-btn-ghost" data-print>Print this page</button></p>
</section>

<section class="p-section">
  <h2 class="p-h2">Every step, in order</h2>
  <?php if (!$events): echo empty_state('Nothing recorded yet.'); else: ?>
  <ol class="jm-log">
  <?php foreach ($events as $ev): ?>
    <li><time datetime="<?= e(date('c', strtotime($ev['at']))) ?>"><?= e(fmt_date($ev['at'], true)) ?></time>
      <span class="jm-kind jm-kind-<?= e(strtolower(strtok($ev['kind'], ' '))) ?>"><?= e($ev['kind']) ?></span>
      <span><strong><?= e($ev['action']) ?></strong><?= $ev['detail'] !== '' ? ' · ' . e($ev['detail']) : '' ?><small><?= e($ev['who']) ?></small></span></li>
  <?php endforeach; ?>
  </ol>
  <?php endif; ?>
</section>
