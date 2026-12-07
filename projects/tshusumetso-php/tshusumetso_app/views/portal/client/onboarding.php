<?php
$keys = array_keys($steps);
$pos = array_search($step, $keys, true);
$submitted = ($onboarding['status'] ?? '') === 'submitted';
?>
<p class="p-lead">Tell us about the company and sign the two agreements. Your progress is saved on each step. <?= $submitted ? pill('Pack submitted', 'good') : pill('Draft', 'neutral') ?></p>

<section id="agreements" class="p-section">
  <h2 class="p-h2">Agreements</h2>
  <?= view('portal/partials/agreements', ['agreements' => $agreements, 'client' => $client, 'user' => $user, 'step' => $step, 'data' => $data]) ?>
</section>

<section class="p-section" id="pack">
  <h2 class="p-h2">Onboarding pack</h2>
  <?php if (!$editable): ?>
    <p class="p-muted">Your pack is with Tshusumetso and can no longer be changed here. Contact your credit analyst if something needs correcting.</p>
    <div class="p-card"><?= view('portal/partials/pack', ['data' => $data]) ?></div>
  <?php else: ?>
  <form method="post" action="/portal/onboarding?step=<?= e($step) ?>" class="p-wizard" data-dirty-guard>
    <?= csrf_field() ?><input type="hidden" name="step" value="<?= e($step) ?>">
    <button type="submit" name="action" value="<?= $step === 'review' ? 'save' : 'next' ?>" class="p-default-submit" tabindex="-1" aria-hidden="true">Continue</button>
    <nav class="p-wizard-steps" aria-label="Onboarding steps">
      <?php foreach ($steps as $key => $st): $i = array_search($key, $keys, true); ?>
        <button type="submit" name="goto" value="<?= e($key) ?>" class="p-wstep<?= $key === $step ? ' is-current' : '' ?><?= $i < $pos ? ' is-past' : '' ?>" <?= $key === $step ? 'aria-current="step"' : '' ?>><span><?= $i + 1 ?></span><?= e($st['label']) ?></button>
      <?php endforeach; ?>
    </nav>

    <div class="p-card">
      <h3 class="p-h3"><?= e($steps[$step]['label']) ?></h3>
      <p class="p-muted p-small"><?= e($steps[$step]['blurb']) ?></p>

      <?php if ($step === 'company'): ?>
        <div class="p-fields">
        <?php foreach (COMPANY_FIELDS as $f): $name = 'f[' . $f['key'] . ']'; $val = (string) ($data[$f['key']] ?? ''); ?>
          <label class="p-field<?= !empty($f['span']) ? ' p-span-2' : '' ?>"><span><?= e($f['label']) ?></span>
          <?php if (!empty($f['textarea'])): ?><textarea name="<?= e($name) ?>" rows="3" maxlength="4000" placeholder="<?= e($f['placeholder'] ?? '') ?>"><?= e($val) ?></textarea>
          <?php else: ?><input name="<?= e($name) ?>" type="<?= e($f['type'] ?? 'text') ?>" value="<?= e($val) ?>" maxlength="4000" placeholder="<?= e($f['placeholder'] ?? '') ?>"><?php endif; ?>
          </label>
        <?php endforeach; ?>
        </div>

      <?php elseif (isset(ONBOARDING_LISTS[$step])): $list = ONBOARDING_LISTS[$step]; $rows = $data[$step] ?? []; $rows[] = []; ?>
        <div class="p-rows" data-rows data-max="<?= MAX_LIST_ROWS ?>">
        <?php foreach ($rows as $i => $row): $blank = $row === []; ?>
          <fieldset class="p-row<?= $blank ? ' p-row-blank' : '' ?>" data-row>
            <legend><?= e($list['item']) ?> <span data-row-num><?= $i + 1 ?></span><?= $blank ? ' <span class="p-muted p-small">(new)</span>' : '' ?></legend>
            <div class="p-fields">
            <?php foreach ($list['fields'] as $f): $name = "rows[{$i}][{$f['key']}]"; $val = (string) ($row[$f['key']] ?? ''); ?>
              <label class="p-field<?= !empty($f['span']) ? ' p-span-2' : '' ?>"><span><?= e($f['label']) ?></span>
              <?php if (!empty($f['textarea'])): ?><textarea name="<?= e($name) ?>" rows="2" maxlength="2000"><?= e($val) ?></textarea>
              <?php else: ?><input name="<?= e($name) ?>" type="<?= e($f['type'] ?? 'text') ?>" value="<?= e($val) ?>" maxlength="2000"><?php endif; ?>
              </label>
            <?php endforeach; ?>
            </div>
            <?php if (!$blank): ?><label class="p-check p-small"><input type="checkbox" name="remove[<?= $i ?>]" value="1"> Remove this <?= e(strtolower($list['item'])) ?></label><?php endif; ?>
          </fieldset>
        <?php endforeach; ?>
        </div>
        <p class="p-small p-muted">Fill in the blank <?= e(strtolower($list['item'])) ?> to add one. <button type="submit" name="action" value="save" class="p-link" data-add-row><?= e($list['add']) ?></button></p>

      <?php else: ?>
        <?= view('portal/partials/pack', ['data' => $data]) ?>
        <?php if (trim((string) $data['legal_name']) === ''): ?><div class="p-flash p-flash-error">Enter the registered legal name on the first step before submitting.</div><?php endif; ?>
      <?php endif; ?>
    </div>

    <div class="p-actions">
      <?php if ($pos > 0): ?><button type="submit" name="action" value="back" class="p-btn p-btn-ghost">Back</button><?php endif; ?>
      <button type="submit" name="action" value="save" class="p-btn p-btn-ghost">Save progress</button>
      <?php if ($step === 'review'): ?>
        <button type="submit" name="action" value="submit" class="p-btn"><?= $submitted ? 'Submit the updated pack' : 'Submit the onboarding pack' ?></button>
      <?php else: ?>
        <button type="submit" name="action" value="next" class="p-btn">Save and continue</button>
      <?php endif; ?>
    </div>
  </form>
  <?php endif; ?>
</section>
