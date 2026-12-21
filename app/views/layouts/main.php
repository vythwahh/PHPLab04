<?php
$me = Auth::user();
$cartCount = (new Cart())->count();
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title ?? 'MiniShop') ?> — MiniShop</title>
  <link rel="stylesheet" href="<?= e(asset('assets/style.css')) ?>">
</head>
<body>
<header class="topbar">
  <div class="wrap topbar-inner">
    <a class="brand" href="<?= e(url('/')) ?>">MiniShop <span class="tag">MVC</span></a>
    <nav class="nav">
      <a href="<?= e(url('/products')) ?>">Sản phẩm</a>
      <a href="<?= e(url('/cart')) ?>">Giỏ hàng<?= $cartCount ? ' (' . $cartCount . ')' : '' ?></a>
      <?php if ($me): ?>
        <a href="<?= e(url('/orders')) ?>"><?= $me->isAdmin() ? 'Đơn hàng' : 'Đơn của tôi' ?></a>
      <?php endif; ?>
      <?php if ($me?->isAdmin()): ?>
        <a href="<?= e(url('/products/create')) ?>">+ Thêm sản phẩm</a>
      <?php endif; ?>
    </nav>
    <div class="account">
      <?php if ($me): ?>
        <span class="me">
          <span class="avatar sm initial"><?= e($me->initial()) ?></span>
          <span><?= e($me->username) ?></span>
          <span class="role role-<?= e($me->role) ?>"><?= e($me->role) ?></span>
        </span>
        <form method="post" action="<?= e(url('/logout')) ?>" class="inline">
          <?= Csrf::field() ?>
          <button class="btn ghost sm">Đăng xuất</button>
        </form>
      <?php else: ?>
        <a class="btn ghost sm" href="<?= e(url('/login')) ?>">Đăng nhập</a>
        <a class="btn sm" href="<?= e(url('/register')) ?>">Đăng ký</a>
      <?php endif; ?>
    </div>
  </div>
</header>
<main class="wrap">
  <?php foreach (Flash::take() as $f): ?>
    <div class="alert alert-<?= e($f['type']) ?>"><?= e($f['message']) ?></div>
  <?php endforeach; ?>
  <?= $content ?>
</main>
<footer class="foot wrap">MiniShop MVC · PHPLab04 · OOP · MVC · Routing</footer>
</body>
</html>
