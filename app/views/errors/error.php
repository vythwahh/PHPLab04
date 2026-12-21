<section class="error-card card">
  <div class="error-code"><?= (int) ($code ?? 404) ?></div>
  <h1><?= e($title ?? 'Đã xảy ra lỗi') ?></h1>
  <?php if (!empty($message)): ?><p class="muted"><?= e($message) ?></p><?php endif; ?>
  <a class="btn btn-primary" href="<?= e(url('/events')) ?>">Về danh sách sự kiện</a>
</section>
