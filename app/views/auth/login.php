<section class="page-head">
  <h1>Đăng nhập</h1>
</section>

<form method="post" action="<?= e(url('/login')) ?>" class="form-card auth-card card" novalidate>
  <?= Csrf::field() ?>
  <?php if (!empty($error)): ?>
    <div class="alert alert-error"><?= e($error) ?></div>
  <?php endif; ?>
  <div class="field">
    <label for="username">Tên đăng nhập</label>
    <input id="username" name="username" type="text" value="<?= e($username ?? '') ?>">
  </div>
  <div class="field">
    <label for="password">Mật khẩu</label>
    <input id="password" name="password" type="password">
  </div>
  <button type="submit" class="btn btn-primary">Đăng nhập</button>
  <p class="small muted">Chưa có tài khoản? <a href="<?= e(url('/register')) ?>">Đăng ký ngay</a>.</p>
</form>
