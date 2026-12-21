<section class="panel center error-page">
  <p class="code"><?= (int) $code ?></p>
  <h1><?= e($title) ?></h1>
  <?php if ($message !== ''): ?><p class="muted"><?= e($message) ?></p><?php endif; ?>
  <a class="btn" href="<?= e(url('/products')) ?>">Về danh sách sản phẩm</a>
</section>
