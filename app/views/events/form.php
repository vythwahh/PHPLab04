<section class="page-head">
  <h1><?= e($title) ?></h1>
</section>

<form method="post" action="<?= e(url($action)) ?>" enctype="multipart/form-data" class="form-card card" novalidate>
  <?= Csrf::field() ?>

  <div class="field">
    <label for="title">Tên sự kiện</label>
    <input id="title" name="title" type="text" value="<?= e($data['title'] ?? '') ?>">
    <?php if (isset($errors['title'])): ?><small class="error"><?= e($errors['title']) ?></small><?php endif; ?>
  </div>

  <div class="field">
    <label for="description">Mô tả</label>
    <textarea id="description" name="description" rows="4"><?= e($data['description'] ?? '') ?></textarea>
    <?php if (isset($errors['description'])): ?><small class="error"><?= e($errors['description']) ?></small><?php endif; ?>
  </div>

  <div class="form-row">
    <div class="field">
      <label for="category">Loại sự kiện</label>
      <select id="category" name="category">
        <option value="">— Chọn —</option>
        <?php foreach (Event::CATEGORIES as $code => $label): ?>
          <option value="<?= e($code) ?>"<?= ($data['category'] ?? '') === $code ? ' selected' : '' ?>><?= e($label) ?></option>
        <?php endforeach; ?>
      </select>
      <?php if (isset($errors['category'])): ?><small class="error"><?= e($errors['category']) ?></small><?php endif; ?>
    </div>

    <div class="field">
      <label for="location">Địa điểm</label>
      <input id="location" name="location" type="text" value="<?= e($data['location'] ?? '') ?>">
      <?php if (isset($errors['location'])): ?><small class="error"><?= e($errors['location']) ?></small><?php endif; ?>
    </div>
  </div>

  <div class="form-row-3">
    <div class="field">
      <label for="start_at">Bắt đầu lúc</label>
      <input id="start_at" name="start_at" type="datetime-local" value="<?= e($data['start_at'] ?? '') ?>">
      <?php if (isset($errors['start_at'])): ?><small class="error"><?= e($errors['start_at']) ?></small><?php endif; ?>
    </div>

    <div class="field">
      <label for="capacity">Sức chứa</label>
      <input id="capacity" name="capacity" type="number" value="<?= e($data['capacity'] ?? '0') ?>">
      <?php if (isset($errors['capacity'])): ?><small class="error"><?= e($errors['capacity']) ?></small><?php endif; ?>
    </div>

    <div class="field">
      <label for="price">Giá vé (đ)</label>
      <input id="price" name="price" type="number" value="<?= e($data['price'] ?? '0') ?>">
      <?php if (isset($errors['price'])): ?><small class="error"><?= e($errors['price']) ?></small><?php endif; ?>
    </div>
  </div>

  <div class="field">
    <label for="image">Ảnh bìa (JPG/PNG/WEBP, tối đa 2 MB)</label>
    <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp">
    <?php if (!empty($currentImage) && is_file(BASE_PATH . '/public/uploads/events/' . basename($currentImage))): ?>
      <p class="small muted">Ảnh hiện tại:</p>
      <img class="preview-img" src="<?= e(asset('uploads/events/' . $currentImage)) ?>" alt="Ảnh hiện tại">
    <?php endif; ?>
    <?php if (isset($errors['image'])): ?><small class="error"><?= e($errors['image']) ?></small><?php endif; ?>
  </div>

  <div class="form-actions">
    <button type="submit" class="btn btn-primary"><?= e($submitLabel) ?></button>
    <a class="btn btn-light" href="<?= e(url($cancelUrl)) ?>">Huỷ</a>
  </div>
</form>
