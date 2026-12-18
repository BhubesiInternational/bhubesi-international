<?php $bk = ['bronze' => '', 'silver' => '', 'gold' => 'wait', 'platinum' => 'ok']; ?>
<section class="page-hero"><div class="wrap">
  <p class="crumbs"><a href="/directory">Directory</a> / <?= h($pr['display_name']) ?></p>
  <div class="store-head"><?= avatar_html($pr, 'pav big') ?><div><p class="eyebrow"><?= h(PROFILE_TYPES[$pr['type']]) ?><?= $pr['club'] ? ' · ' . h($pr['club']) : '' ?></p><h1><?= h($pr['display_name']) ?></h1><p class="lede"><?= h($pr['headline']) ?></p>
  <div class="chips"><?php if ($pr['verified']): ?><span class="verified">Verified</span><?php endif; ?><?php foreach ($badges as $b): ?><span class="pbadge <?= h($bk[$b['tier']] ?? '') ?>" title="<?= h($b['description']) ?>"><?= h($b['name']) ?></span><?php endforeach; ?></div></div></div>
</div></section>
<section class="sect"><div class="wrap">
<?php if (!$public): ?><div class="pflash info">Not public. Only you and our team can see this page.</div><?php endif; ?>
<?= err_box($err) ?>
<div class="split2">
  <div class="box"><?php if ($pr['bio']): ?><div class="prose"><p><?= nl2br(h($pr['bio'])) ?></p></div><?php endif; ?>
    <dl class="kv"><?php foreach (['city' => 'Area', 'organisation' => 'Organisation'] as $k => $l): if ($pr[$k] && !($k === 'organisation' && $pr[$k] === $pr['display_name'])): ?><dt><?= $l ?></dt><dd><?= h($pr[$k]) ?></dd><?php endif; endforeach; ?>
    <?php if ($pr['website']): ?><dt>Website</dt><dd><a href="<?= h($pr['website']) ?>" target="_blank" rel="noopener nofollow"><?= h(preg_replace('#^https://#', '', $pr['website'])) ?></a></dd><?php endif; ?></dl>
    <?php if ($opps): ?><h3 class="u-mt14">Open opportunities</h3><?php foreach ($opps as $o): ?><div class="dcard"><span class="tag"><?= h(OPP_CATS[$o['category']] ?? '') ?></span><h3><?= h($o['title']) ?></h3><p><?= nl2br(h($o['description'])) ?></p></div><?php endforeach; endif; ?>
  </div>
  <aside class="aside"><div class="box" id="contact"><h3>Get in touch</h3>
    <?php if ($pr['whatsapp_public']): ?><a class="btn ghost" href="<?= h(wa_link($pr['whatsapp_public'], 'Sawubona, I found you on Football Connection')) ?>" target="_blank" rel="noopener">Message on WhatsApp</a><?php endif; ?>
    <?php if ($owner): ?><a class="btn ghost" href="/my/profile">Edit my profile</a>
    <?php elseif ($me && $me['status'] === 'active' && !$me['is_minor']): ?><form method="post" action="/people/<?= h($pr['slug']) ?>" class="pform wide"><?= csrf_field() ?><label>Message<textarea name="message" rows="4" maxlength="1500" required></textarea></label><p class="muted">Sent by email. They reply to your email address.</p><button class="btn">Send message</button></form>
    <?php elseif (!$me): ?><a class="btn" href="/sign-in">Sign in to send a message</a><?php endif; ?></div></aside>
</div>
</div></section>
