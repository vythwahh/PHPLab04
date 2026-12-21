<?php /** Form dùng chung cho Thêm và Sửa. Cần: $action, $data, $errors, $product (null khi thêm). */ ?>
<section class="page-head"><h1><?= e($title) ?></h1></section>
<form class="panel form narrow" method="post" action="<?= e(url($action)) ?>" enctype="multipart/form-data" novalidate>
  <?= Csrf::field() ?>
  <label>Tên sản phẩm
    <input name="name" value="<?= e($data['name'] ?? '') ?>" maxlength="120">
  </label>
  <?php if (isset($errors['name'])): ?><p class="err"><?= e($errors['name']) ?></p><?php endif; ?>

  <div class="row2">
    <div>
      <label>Giá (đồng)
        <input name="price" type="number" step="1000" value="<?= e($data['price'] ?? '') ?>">
      </label>
      <?php if (isset($errors['price'])): ?><p class="err"><?= e($errors['price']) ?></p><?php endif; ?>
    </div>
    <div>
      <label>Số lượng
        <input name="qty" type="number" value="<?= e($data['qty'] ?? '') ?>">
      </label>
      <?php if (isset($errors['qty'])): ?><p class="err"><?= e($errors['qty']) ?></p><?php endif; ?>
    </div>
  </div>

  <label>Ảnh sản phẩm (JPG/PNG/WEBP, tối đa 2 MB)
    <input type="file" name="image" accept="image/*">
  </label>
  <?php if (isset($errors['image'])): ?><p class="err"><?= e($errors['image']) ?></p><?php endif; ?>

  <?php if ($product?->image() && is_file(BASE_PATH . '/public/uploads/products/' . basename($product->image()))): ?>
    <div class="current-image">
      <img src="<?= e(asset('uploads/products/' . $product->image())) ?>" alt="Ảnh hiện tại">
      <span class="muted small">Ảnh hiện tại. Chọn file mới để thay.</span>
    </div>
  <?php endif; ?>

  <div class="actions">
    <button class="btn"><?= $product ? 'Lưu thay đổi' : 'Thêm sản phẩm' ?></button>
    <a class="btn ghost" href="<?= e(url($product ? '/products/' . $product->id() : '/products')) ?>">Huỷ</a>
  </div>
</form>
