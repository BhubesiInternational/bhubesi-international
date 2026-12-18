<section class="page-hero facet"><div class="wrap">
  <p class="crumbs"><a href="/branches">Branches</a> / <?= h($b['name']) ?></p>
  <h1><?= h($b['name']) ?></h1>
  <p class="lede"><?= h(implode(' · ', array_filter([$b['club'] . ' supporters', $b['city'], $b['region']]))) ?></p>
</div></section>
<section class="sect"><div class="wrap">
<?= err_box($err) ?>
<div class="split2">
  <div>
    <?php if ($b['about']): ?><div class="prose"><p><?= nl2br(h($b['about'])) ?></p></div><?php endif; ?>
    <div class="sect-h u-mt36"><div><h2>Notices and events</h2><?php if (!$isMember): ?><p>Members also see the branch’s private notices.</p><?php endif; ?></div></div>
    <?php if (!$posts): ?><div class="empty-box"><?= $isMember ? 'Nothing posted yet.' : 'No public notices yet. Members see branch notices here after joining.' ?></div><?php endif; ?>
    <div class="dir-grid"><?php foreach ($posts as $p): ?><article class="dcard"><div class="tagrow"><span class="tag<?= $p['kind'] === 'event' ? ' ok' : '' ?>"><?= $p['kind'] === 'event' ? 'Event · ' . h(fdate($p['event_date'])) : 'Notice · ' . h(when($p['created'], false)) ?></span><?php if ($p['members_only']): ?><span class="tag">Members</span><?php endif; ?></div><h3><?= h($p['title']) ?></h3><?php if ($p['location']): ?><p><?= h($p['location']) ?></p><?php endif; ?><p><?= nl2br(h($p['body'])) ?></p></article><?php endforeach; ?></div>
  </div>
  <aside class="aside">
    <div class="box">
      <dl class="kv"><dt>Club</dt><dd><?= h($b['club']) ?></dd><dt>Area</dt><dd><?= h($b['city'] ?: '—') ?></dd><dt>We meet</dt><dd><?= h($b['meeting_place'] ?: 'Ask the branch') ?><?= $b['meeting_time'] ? '<br>' . h($b['meeting_time']) : '' ?></dd><dt>On the platform</dt><dd><?= h(safe_count($n)) ?> members</dd></dl>
      <div class="pactions">
      <?php if ($isExec): ?><a class="btn" href="/my/branch/<?= (int)$b['id'] ?>">Manage branch</a>
      <?php elseif ($isMember): ?><?= status_badge('approved', 'You are a member') ?>
      <?php elseif ($pending): ?><?= status_badge('pending', 'Request waiting for the executive') ?>
      <?php else: ?><form method="post" action="/branches/<?= h($b['slug']) ?>"><?= csrf_field() ?><input type="hidden" name="act" value="join"><button class="btn"><?= $u ? 'Ask to join this branch' : 'Sign in to join' ?></button></form><?php endif; ?>
      <?php if ($b['whatsapp_link'] && $isMember): ?><a class="btn ghost" href="<?= h($b['whatsapp_link']) ?>" target="_blank" rel="noopener">Branch WhatsApp group</a><?php endif; ?>
      </div>
      <?php if (!$isMember && !$hasExec): ?><p class="muted">This branch has no executive on the platform yet, so our moderators confirm new members.</p><?php endif; ?>
    </div>
    <div class="box"><h3>Contact the branch</h3>
      <?php if ($u && $u['status'] === 'active'): ?><form method="post" action="/branches/<?= h($b['slug']) ?>" class="pform wide"><?= csrf_field() ?><input type="hidden" name="act" value="contact"><label>Message<textarea name="message" rows="4" maxlength="1500" required></textarea></label><p class="muted">Sent by email to the branch executive. They reply to your email address; their contact details stay private until they do.</p><button class="btn ghost">Send message</button></form>
      <?php else: ?><p class="muted">Sign in to send the branch a message through the platform.</p><a class="btn ghost" href="/sign-in">Sign in</a><?php endif; ?></div>
  </aside>
</div>
<?php if (!empty($pins)): ?><div class="u-mt36"><p class="eyebrow">From our Facebook page</p><h2>In the news</h2><?php partial('pins', ['pins' => $pins]); ?></div><?php endif; ?>
</div></section>
