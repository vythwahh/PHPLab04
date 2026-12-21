<section class="page-head">
  <h1>Đăng ký tài khoản</h1>
</section>

<form method="post" action="<?= e(url('/register')) ?>" class="form-card auth-card card" novalidate>
  <?= Csrf::field() ?>
  <div class="field">
    <label for="username">Tên đăng nhập</label>
    <input id="username" name="username" type="text" value="<?= e($data['username'] ?? '') ?>">
    <?php if (isset($errors['username'])): ?><small class="error"><?= e($errors['username']) ?></small><?php endif; ?>
  </div>
  <div class="field">
    <label for="email">Email</label>
    <input id="email" name="email" type="email" value="<?= e($data['email'] ?? '') ?>">
    <?php if (isset($errors['email'])): ?><small class="error"><?= e($errors['email']) ?></small><?php endif; ?>
  </div>
  <div class="field">
    <label for="full_name">Họ tên</label>
    <input id="full_name" name="full_name" type="text" value="<?= e($data['full_name'] ?? '') ?>">
    <?php if (isset($errors['full_name'])): ?><small class="error"><?= e($errors['full_name']) ?></small><?php endif; ?>
  </div>
  <div class="field">
    <label for="password">Mật khẩu (tối thiểu 8 ký tự)</label>
    <input id="password" name="password" type="password">
    <?php if (isset($errors['password'])): ?><small class="error"><?= e($errors['password']) ?></small><?php endif; ?>
  </div>
  <div class="field">
    <label for="password_confirm">Nhập lại mật khẩu</label>
    <input id="password_confirm" name="password_confirm" type="password">
    <?php if (isset($errors['password_confirm'])): ?><small class="error"><?= e($errors['password_confirm']) ?></small><?php endif; ?>
  </div>
  <button type="submit" class="btn btn-primary">Tạo tài khoản</button>
  <p class="small muted">Đã có tài khoản? <a href="<?= e(url('/login')) ?>">Đăng nhập</a>.</p>
</form>
