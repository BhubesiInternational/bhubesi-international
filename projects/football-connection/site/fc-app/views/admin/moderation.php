<h1>Moderation</h1><p class="lede">Remove anything misleading, abusive, unsafe or unlawful. Each action is logged with your reason.</p>
<div class="tabs"><?php foreach (MOD_TABS as $k => $l): ?><a href="?tab=<?= $k ?>"<?= $tab === $k ? ' aria-current="page"' : '' ?>><?= h($l) ?></a><?php endforeach; ?></div>
<div class="card"><div class="table"><table><tbody>
<?php foreach ($rows as $r): ?>
<?php if ($tab === 'listings'): ?><tr><td><b><?= h($r['title']) ?></b><br><small><?= h($r['display_name']) ?> · <?= h($r['category']) ?></small><div class="pre"><?= h(excerpt($r['description'], 300)) ?></div></td><td><?= badge($r['status']) ?></td><td><?= mod_btn('listing', (int)$r['id'], $r['status'] === 'removed', $tab) ?></td></tr>
<?php elseif ($tab === 'opportunities'): ?><tr><td><b><?= h($r['title']) ?></b><br><small><?= h($r['display_name']) ?></small><div class="pre"><?= h(excerpt($r['description'], 300)) ?></div></td><td><?= badge($r['status']) ?></td><td><?= mod_btn('opportunity', (int)$r['id'], $r['status'] === 'removed', $tab) ?></td></tr>
<?php elseif ($tab === 'posts'): ?><tr><td><b><?= h($r['title']) ?></b><br><small><?= h($r['bname']) ?> · <?= $r['members_only'] ? 'Members' : 'Public' ?></small><div class="pre"><?= h(excerpt($r['body'], 300)) ?></div></td><td></td><td><?= mod_btn('post', (int)$r['id'], false, $tab) ?></td></tr>
<?php elseif ($tab === 'profiles'): ?><tr><td><a href="<?= h(profile_url($r)) ?>" target="_blank" rel="noopener"><?= h($r['display_name']) ?></a><br><small><?= h(PROFILE_TYPES[$r['type']] ?? '') ?> · <?= h($r['headline']) ?></small></td><td><?= badge($r['status']) ?></td><td><?= mod_btn('profile', (int)$r['id'], $r['status'] === 'hidden', $tab) ?></td></tr>
<?php else: ?><tr><td><b><?= h($r['display_name']) ?></b> · <?= h(when($r['created'])) ?><div class="pre"><?= h(excerpt($r['message'] ?? '', 300)) ?></div></td><td colspan="2"><small>Quote requests go to the business. Shown here for safety checks only.</small></td></tr>
<?php endif; ?>
<?php endforeach; ?>
<?php if (!$rows): ?><tr><td>Nothing here.</td></tr><?php endif; ?>
</tbody></table></div></div>
