<?php
/* The management system. Same brand, plainer tools. Never indexed. */
$u = $user; $p = path();
?><!doctype html>
<html lang="en-ZA">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="robots" content="noindex,nofollow"><meta name="csrf" content="<?= h(csrf()) ?>">
<title><?= h($page['title']) ?> · FC Management</title>
<link rel="icon" type="image/png" href="/assets/img/icon-32.png">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;600;700&amp;family=Poppins:wght@400;500;600&amp;display=swap">
<link rel="stylesheet" href="<?= asset('css/admin.css') ?>">
</head>
<body class="<?= $u && is_staff($u) ? 'in' : 'out' ?>">
<?php if ($u && is_staff($u)): $counts = admin_counts(); ?>
<header class="top">
  <a class="brand" href="/admin"><img src="/assets/img/logo.png" alt="" width="46" height="32"><span>Management</span></a>
  <nav aria-label="Management">
  <?php foreach (ADMIN_PAGES as $href => [$label, $roles]): if (!can_open($u, $roles)) continue; $n = $counts[$href] ?? 0;
    $on = $href === '/admin' ? $p === '/admin' : ($p === $href || str_starts_with($p, $href . '/')); ?>
    <a href="<?= $href ?>"<?= $on ? ' aria-current="page"' : '' ?>><?= h($label) ?><?php if ($n): ?> <em class="n"><?= $n ?></em><?php endif; ?></a>
  <?php endforeach; ?>
  </nav>
  <div class="who"><span><?= h($u['name'] ?: $u['email']) ?> <em><?= h(STAFF_LABELS[$u['staff_role']] ?? ucfirst($u['staff_role'])) ?></em></span><a class="link" href="/my">My space</a><a class="link" href="/">Website</a><form method="post" action="/sign-out"><?= csrf_field() ?><button class="link">Sign out</button></form></div>
</header>
<main class="wrap">
<?php else: ?>
<main class="auth">
<?php endif; ?>
<?php if ($flash): ?><div class="flash <?= h($flash[0] === 'ok' ? 'ok' : 'bad') ?>" role="status"><?= h($flash[1]) ?></div><?php endif; ?>
<?= $content ?>
</main>
<footer class="foot">Football Connection management · governed by <?= h(OWNER_EMAIL) ?> · every decision is logged</footer>
<script src="<?= asset('js/app.js') ?>" defer></script>
<?php foreach ($page['scripts'] as $s): ?><script src="<?= asset('js/' . $s) ?>" defer></script><?php endforeach; ?>
</body>
</html>
