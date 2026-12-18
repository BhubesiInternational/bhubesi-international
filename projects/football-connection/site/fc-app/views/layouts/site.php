<?php
/* The public website and member space share this layout. Each section sets its own theme
   (body class t-<theme>) so Branches, Marketplace, Legends, Partners and Memorial each feel distinct. */
$u = $user;
$theme = $page['theme'];
$isMy = str_starts_with(path(), '/my');
$notice = setting('notice', []);
$remember = remembrance_today();
$canon = $page['canonical'] ?? (SITE_URL . (path() === '/' ? '/' : path()));
?><!doctype html>
<html lang="en-ZA">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= h($page['title'] === SITE_NAME ? 'Football Connection · More than just a fan' : $page['title'] . ' · Football Connection') ?></title>
<meta name="description" content="<?= h($page['desc']) ?>">
<?php if ($page['noindex'] || $isMy): ?><meta name="robots" content="noindex"><?php else: ?><link rel="canonical" href="<?= h($canon) ?>"><?php endif; ?>
<meta name="theme-color" content="<?= $theme === 'memorial' ? '#141212' : '#D40D12' ?>">
<meta name="csrf" content="<?= h(csrf()) ?>">
<meta property="og:type" content="website"><meta property="og:site_name" content="Football Connection">
<meta property="og:title" content="<?= h($page['title']) ?>"><meta property="og:description" content="<?= h($page['desc']) ?>">
<meta property="og:url" content="<?= h($canon) ?>"><meta property="og:image" content="<?= h(SITE_URL) ?>/assets/img/og.jpg?v=6"><meta property="og:image:width" content="1200"><meta property="og:image:height" content="630"><meta property="og:image:alt" content="Football Connection: the supporter network, connected">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" type="image/png" sizes="32x32" href="/assets/img/icon-32.png"><link rel="icon" type="image/png" sizes="192x192" href="/assets/img/icon-192.png"><link rel="apple-touch-icon" href="/assets/img/icon-180.png"><link rel="manifest" href="/manifest.webmanifest">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&amp;family=Poppins:wght@300;400;500;600&amp;display=swap">
<link rel="stylesheet" href="<?= asset('css/site.css') ?>">
<link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body class="<?= h(trim("t-" . ($theme ?: "story") . ($isMy ? " t-my" : ""))) ?>"<?= $u ? " data-name=\"" . h($u["name"]) . "\" data-email=\"" . h($u["email"]) . "\"" : "" ?>>
<a class="skip" href="#main">Skip to content</a>
<?php if ($remember && ($remember['minute'] || path() === '/')): ?>
<div class="site-notice remember-bar" role="region" aria-label="Remembrance"><div class="wrap"><span><?= h($remember['text']) ?> <a href="<?= h($remember['url']) ?>">Light a candle</a></span></div></div>
<?php endif; ?>
<?php if (!empty($notice['active']) && !empty($notice['text']) && $theme !== 'memorial'): ?>
<div class="site-notice <?= h(['warn' => 'warn', 'good' => 'good'][$notice['tone'] ?? ''] ?? '') ?>" role="region" aria-label="Notice" data-notice="<?= h(substr(md5(($notice['updated'] ?? '') . $notice['text']), 0, 10)) ?>"><div class="wrap"><span><?= h($notice['text']) ?><?php if (!empty($notice['link'])): ?> <a href="<?= h($notice['link']) ?>"><?= h($notice['link_label'] ?: 'Read more') ?></a><?php endif; ?></span><button type="button" class="notice-x" aria-label="Dismiss notice">Close</button></div></div>
<?php endif; ?>
<header class="nav">
  <div class="wrap">
    <a href="/" aria-label="Football Connection home"><img src="/assets/img/logo.png" alt="Football Connection" width="66" height="46"></a>
    <nav id="menu" aria-label="Main">
      <a href="/branches"<?= cur('/branches') ?>>Branches</a>
      <a href="/marketplace"<?= cur('/marketplace') ?>>Marketplace</a>
      <a href="/updates"<?= cur('/updates') ?>>Updates</a>
      <a href="/legends"<?= cur('/legends') ?>>Legends</a>
      <a href="/memorial"<?= cur('/memorial') ?>>Memorial</a>
      <details class="more" id="navMore">
        <summary>More</summary>
        <div class="more-panel">
          <a href="/platform"<?= cur('/platform') ?>>How it works</a>
          <a href="/partners"<?= cur('/partners') ?>>Partners</a>
          <a href="/gallery"<?= cur('/gallery') ?>>Video gallery</a>
          <a href="/events"<?= cur('/events') ?>>Events</a>
          <a href="/programmes"<?= cur('/programmes') ?>>Programmes</a>
          <a href="/opportunities"<?= cur('/opportunities') ?>>Opportunities</a>
          <a href="/heritage"<?= cur('/heritage') ?>>Heritage</a>
          <a href="/contact"<?= cur('/contact') ?>>Contact</a>
        </div>
      </details>
      <?php if ($u): ?><a class="only-mobile" href="/my">My space</a><?php else: ?><a class="only-mobile" href="/sign-in">Sign in</a><?php endif; ?>
    </nav>
    <div class="nav-acts">
      <?php if ($u): ?>
        <?php if (is_staff($u)): ?><a class="btn ghost small hide-s" href="/admin">Manage</a><?php endif; ?>
        <a class="btn join" href="/my"><span class="ini-dot" aria-hidden="true"><?= h(initials($u['name'] ?: $u['email'])) ?></span> My space</a>
      <?php else: ?>
        <a class="btn ghost small hide-s" href="/sign-in">Sign in</a>
        <a class="btn join" href="/join">Join free</a>
      <?php endif; ?>
      <button class="btn menu-btn" id="menuBtn" type="button" aria-expanded="false" aria-controls="menu">Menu</button>
    </div>
  </div>
</header>
<?php if ($isMy && $u): partial('my_nav', ['u' => $u]); endif; ?>
<main id="main">
<?php if ($flash): ?><div class="wrap flash-wrap"><div class="pflash <?= h($flash[0] === 'ok' ? 'ok' : ($flash[0] === 'info' ? 'info' : 'bad')) ?>" role="status"><?= h($flash[1]) ?></div></div><?php endif; ?>
<?= $content ?>
</main>
<footer class="site">
  <div class="wrap">
    <div class="cols">
      <div><img src="/assets/img/logo.png" alt="Football Connection" width="80" height="56" loading="lazy"><p><b>More than just a fan.</b> A purpose-driven supporter empowerment platform for supporters, branches, businesses, legends and partners. Independent and club-agnostic. Built in Soweto.</p>
        <p><a class="social-link" href="https://www.facebook.com/profile.php?id=61596085895098" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M13.5 22v-8h2.7l.4-3.2h-3.1V8.8c0-.9.3-1.6 1.6-1.6h1.7V4.3c-.3 0-1.3-.1-2.5-.1-2.5 0-4.1 1.5-4.1 4.2v2.4H7.4V14h2.8v8h3.3z"/></svg> Football Connection on Facebook</a></p></div>
      <div><h4>Who we serve</h4><ul><li><a href="/supporters">Supporters</a></li><li><a href="/branches">Branches</a></li><li><a href="/marketplace">Supporter businesses</a></li><li><a href="/legends">Legends</a></li><li><a href="/partners">Partners</a></li></ul></div>
      <div><h4>Take part</h4><ul><li><a href="/join">Join free</a></li><li><a href="/branches#directory">Find your branch</a></li><li><a href="/marketplace">Marketplace</a></li><li><a href="/opportunities">Opportunities</a></li><li><a href="/directory">Member directory</a></li><li><a href="/memorial">Memorial</a></li></ul></div>
      <div><h4>Explore</h4><ul><li><a href="/updates">Latest updates</a></li><li><a href="/platform">How it works</a></li><li><a href="/heritage">Heritage archive</a></li><li><a href="/programmes">Community programmes</a></li><li><a href="/events">Events and initiatives</a></li><li><a href="/gallery">Video gallery</a></li><li><a href="/contact">Contact</a></li><li><a href="/privacy">Privacy notice</a></li></ul></div>
    </div>
    <div class="base"><span>© <?= date('Y') ?> Football Connection, an initiative of A Free Can Foundation (in formation). Independent and not affiliated with any club, league or federation.</span><span>Made in Soweto · <?= $u ? '<form method="post" action="/sign-out" class="inline">' . csrf_field() . '<button class="linkbtn">Sign out</button></form>' : '<a href="/sign-in">Sign in</a>' ?></span></div>
  </div>
</footer>
<?php
/* Phone bottom bar: the five places people use most, always one thumb away. */
$tabs = [
  ['/', 'Home', 'M3 11l9-7 9 7v9a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z'],
  ['/branches', 'Branches', 'M12 2a6 6 0 0 0-6 6c0 4.5 6 12 6 12s6-7.5 6-12a6 6 0 0 0-6-6zm0 8.5A2.5 2.5 0 1 1 12 5.5a2.5 2.5 0 0 1 0 5z'],
  ['/marketplace', 'Market', 'M4 7h16l-1.2 12.1a1 1 0 0 1-1 .9H6.2a1 1 0 0 1-1-.9zM9 7a3 3 0 0 1 6 0'],
  ['/updates', 'Updates', 'M4 5h16v11H8l-4 4zM8 9h8M8 12h5'],
  $u ? ['/my', 'My space', 'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zm-8 9a8 8 0 0 1 16 0'] : ['/join', 'Join', 'M12 5v14M5 12h14'],
];
?>
<nav class="tabbar" aria-label="Quick links">
<?php foreach ($tabs as [$href, $label, $d]): $on = $href === '/' ? path() === '/' : (path() === $href || str_starts_with(path(), $href . '/')); ?>
  <a href="<?= h($href) ?>"<?= $on ? ' aria-current="page"' : '' ?><?= $href === '/join' ? ' class="tab-join"' : '' ?>><svg viewBox="0 0 24 24" aria-hidden="true"><path d="<?= $d ?>"/></svg><span><?= h($label) ?></span></a>
<?php endforeach; ?>
</nav>
<button class="top-btn" type="button" aria-label="Back to top">↑</button>
<script src="<?= asset('js/main.js') ?>" defer></script>
<script src="<?= asset('js/app.js') ?>" defer></script>
<?php foreach ($page['scripts'] as $s): ?><script src="<?= asset('js/' . $s) ?>" defer></script>
<?php endforeach; ?>
</body>
</html>
