<?php /* Branches: the story, then the live, verified directory. */ ?>
<section class="phero facet"><div class="wrap">
  <div><p class="crumbs"><a href="/">Home</a> / <a href="/#serve">Who we serve</a> / Branches</p>
  <p class="eyebrow u-red-l">For branches</p><h1>Tools to <span>serve.</span></h1><p class="lede">We have seen branches organise marches, run welfare structures, arrange buses and look after members. Now we want to give you the tools to do it better.</p>
  <div class="cta cta-row"><a class="btn" href="/join?role=member">Join free</a><a class="btn ghost btn-outline-w2" href="/contact">Talk to us</a></div></div>
  <img src="/assets/img/march-briefing.jpg" alt="Branch marshals at a pre-march briefing">
</div></section>
<section><div class="wrap">
  <div class="head"><p class="eyebrow">What we do for you</p><h2>How the platform serves branches</h2></div>
  <div class="gives"><div><h3>Organise</h3><p>Member lists, notices and events in one place, instead of scattered group chats.</p></div><div><h3>Communicate</h3><p>Reach your members and other branches with verified, moderated channels.</p></div><div><h3>Run programmes</h3><p>Bring workshops on GBVF, mental health, substance abuse and unemployment to your community, with partners behind you.</p></div><div><h3>Welfare</h3><p>Strengthen the welfare structures, burial support and stokvels your members already rely on, through regulated partners.</p></div><div><h3>Be recognised</h3><p>Show the impact your branch creates, with evidence that partners and government can see.</p></div><div><h3>Have a voice</h3><p>Branches elect representatives to the Supporter Advisory Council.</p></div></div>
  <p class="eyebrow u-mt36">The other pillars</p><div class="otherp"><a href="/supporters">Supporters</a><a href="/marketplace">Businesses</a><a href="/legends">Legends</a><a href="/partners">Partners</a></div>
</div></section>
<section class="people" id="directory"><div class="wrap">
  <div class="head"><p class="eyebrow">Branch directory</p><h2>Find your supporters community</h2><p class="lede">We list a branch or structure once its details and authorised representatives have been verified, so the directory is small for now and growing.</p></div>
  <form class="filters" method="get" action="/branches#directory"><label class="sr" for="bq">Search branches</label><input id="bq" name="q" type="search" placeholder="Search by branch, area or region" value="<?= h($qs) ?>" data-filter="#branchGrid" data-count="#brCount"><select name="region" aria-label="Region"><option value="">All regions</option><?php foreach ($regions as $r): ?><option<?= sel($r, $region) ?>><?= h($r) ?></option><?php endforeach; ?></select><button class="btn ghost">Search</button></form>
  <p class="count-line" id="brCount"><?= count($rows) ?> verified <?= count($rows) === 1 ? 'branch' : 'branches' ?></p>
  <div class="dir-grid" id="branchGrid">
  <?php foreach ($rows as $b): ?>
    <a class="dcard" href="/branches/<?= h($b['slug']) ?>" data-search="<?= h(mb_strtolower($b['name'] . ' ' . $b['city'] . ' ' . $b['region'])) ?>">
      <div class="dhead"><span class="mono" aria-hidden="true"><?= h(initials($b['name'])) ?></span><div><h3><?= h($b['name']) ?></h3><p><?= h(implode(' · ', array_filter([$b['city'], $b['region']]))) ?></p></div></div>
      <?php if ($b['about']): ?><p><?= h(excerpt($b['about'], 150)) ?></p><?php endif; ?>
      <div class="tagrow"><span class="tag ok">Verified</span><?php if ((int)$b['n'] >= SMALL_COUNT): ?><span class="tag"><?= (int)$b['n'] ?> members on the platform</span><?php endif; ?><?php if ($b['meeting_time']): ?><span class="tag">Meets: <?= h(excerpt($b['meeting_time'], 40)) ?></span><?php endif; ?></div>
      <span class="go">Open branch page →</span>
    </a>
  <?php endforeach; ?>
    <div class="dcard add"><h3>Don't see your branch?</h3><p>Register it, and we will verify the details with your authorised representatives before it is listed.</p><a class="btn" href="/branches/register">Register a branch</a></div>
  </div>
</div></section>
<section><div class="wrap">
  <div class="head"><p class="eyebrow">How it works</p><h2>Join a branch, or build a new one</h2><p class="lede">Branch registration and branch membership are separate processes, so every branch can trust who speaks for it.</p></div>
  <div class="paths">
    <div><span class="pk">A</span><h3>Request to join</h3><p>Find your branch in the directory and ask to join. Your branch executive approves you and sees only your name and card number.</p><a class="btn" href="<?= $user ? '/my/roles#join-branch' : '/join?role=member' ?>">Join a branch</a></div>
    <div><span class="pk">B</span><h3>Register a branch</h3><p>Register your branch with its area and leadership. Our moderators verify it with you before it is listed. Branches never handle money on the platform.</p><a class="btn" href="/branches/register">Register a branch</a></div>
    <div><span class="pk">C</span><h3>Keep your details current</h3><p>Once your branch is verified, its executive posts notices and events, approves members and keeps details current from My space.</p><a class="btn ghost" href="<?= $user ? '/my' : '/sign-in' ?>">Manage your branch</a></div>
  </div>
</div></section>
<section class="join-band" id="join"><div class="wrap">
  <div><h2>Be part of the platform from the start</h2><p>Accounts are open and free. Join now, and help shape what we build next together.</p></div>
  <div class="join-actions u-grid12"><a class="btn btn-white" href="/join">Join free</a><a class="btn ghost btn-outline-w" href="/partners#enquire">Partner with us</a></div>
</div></section>
