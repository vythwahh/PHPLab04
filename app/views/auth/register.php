<?php
$fields = [
    'username'  => ['Username', 'text'],
    'email'     => ['Email', 'email'],
    'full_name' => ['Họ và tên', 'text'],
];
?>
<section class="panel form auth-box">
  <h1>Đăng ký</h1>
  <form method="post" action="<?= e(url('/register')) ?>" novalidate>
    <?= Csrf::field() ?>
    <?php foreach ($fields as $name => [$label, $type]): ?>
      <label><?= e($label) ?>
        <input type="<?= $type ?>" name="<?= $name ?>" value="<?= e($data[$name] ?? '') ?>">
      </label>
      <?php if (isset($errors[$name])): ?><p class="err"><?= e($errors[$name]) ?></p><?php endif; ?>
    <?php endforeach; ?>
    <label>Mật khẩu <input type="password" name="password"></label>
    <?php if (isset($errors['password'])): ?><p class="err"><?= e($errors['password']) ?></p><?php endif; ?>
    <label>Nhập lại mật khẩu <input type="password" name="password_confirm"></label>
    <?php if (isset($errors['password_confirm'])): ?><p class="err"><?= e($errors['password_confirm']) ?></p><?php endif; ?>
    <div class="actions"><button class="btn block">Tạo tài khoản</button></div>
  </form>
  <p class="center muted small">Đã có tài khoản? <a href="<?= e(url('/login')) ?>">Đăng nhập</a></p>
</section>
