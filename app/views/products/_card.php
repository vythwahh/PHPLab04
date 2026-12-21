<?php /** Một thẻ sản phẩm. Cần biến $p (Product). */ ?>
<article class="card">
  <a class="thumb" href="<?= e(url('/products/' . $p->id())) ?>">
    <?php if ($p->image() && is_file(BASE_PATH . '/public/uploads/products/' . basename($p->image()))): ?>
      <img src="<?= e(asset('uploads/products/' . $p->image())) ?>" alt="<?= e($p->name()) ?>">
    <?php else: ?>
      <span class="noimg">Chưa có ảnh</span>
    <?php endif; ?>
  </a>
  <div class="card-body">
    <h3><a href="<?= e(url('/products/' . $p->id())) ?>"><?= e($p->name()) ?></a></h3>
    <p class="price"><?= money($p->price()) ?></p>
    <p class="muted small">
      <?= $p->inStock() ? 'Còn ' . $p->qty() . ' sản phẩm' : '<span class="out">Hết hàng</span>' ?> · #<?= $p->id() ?>
    </p>
  </div>
</article>
