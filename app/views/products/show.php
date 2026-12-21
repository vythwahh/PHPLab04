<p class="crumb"><a href="<?= e(url('/products')) ?>">← Sản phẩm</a></p>
<section class="panel detail">
  <div class="detail-img">
    <?php if ($product->image() && is_file(BASE_PATH . '/public/uploads/products/' . basename($product->image()))): ?>
      <img src="<?= e(asset('uploads/products/' . $product->image())) ?>" alt="<?= e($product->name()) ?>">
    <?php else: ?>
      <span class="noimg">Chưa có ảnh</span>
    <?php endif; ?>
  </div>
  <div>
    <p class="muted small">Mã sản phẩm #<?= $product->id() ?></p>
    <p class="price big"><?= money($product->price()) ?></p>
    <h1><?= e($product->name()) ?></h1>
    <p><?= $product->inStock() ? 'Còn ' . $product->qty() . ' sản phẩm' : '<span class="out">Hết hàng</span>' ?></p>
    <?php if (Auth::isAdmin()): ?>
      <div class="actions admin-actions">
        <a class="btn ghost" href="<?= e(url('/products/' . $product->id() . '/edit')) ?>">Sửa</a>
        <form method="post" action="<?= e(url('/products/' . $product->id() . '/delete')) ?>" class="inline" onsubmit="return confirm('Xoá sản phẩm này?');">
          <?= Csrf::field() ?>
          <button class="btn danger">Xoá</button>
        </form>
      </div>
    <?php endif; ?>
  </div>
</section>
