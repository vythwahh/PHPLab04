<section class="panel form auth-box">
  <h1>Đăng nhập</h1>
  <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
  <form method="post" action="<?= e(url('/login')) ?>" novalidate>
    <?= Csrf::field() ?>
    <label>Username <input name="username" value="<?= e($username) ?>" autocomplete="username"></label>
    <label>Mật khẩu <input type="password" name="password" autocomplete="current-password"></label>
    <div class="actions"><button class="btn block">Đăng nhập</button></div>
  </form>
  <p class="center muted small">Chưa có tài khoản? <a href="<?= e(url('/register')) ?>">Đăng ký</a></p>
</section>
