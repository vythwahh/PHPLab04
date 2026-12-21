<section class="page-head">
  <h1>Sự kiện</h1>
  <p class="muted"><?= (int) $result['total'] ?> sự kiện</p>
</section>

<form method="get" action="<?= e(url('/events')) ?>" class="filter-bar card">
  <input type="text" name="q" placeholder="Tìm theo tên hoặc địa điểm..." value="<?= e($filters['q']) ?>">
  <select name="category">
    <option value="">Mọi loại</option>
    <?php foreach (Event::CATEGORIES as $code => $label): ?>
      <option value="<?= e($code) ?>"<?= $filters['category'] === $code ? ' selected' : '' ?>><?= e($label) ?></option>
    <?php endforeach; ?>
  </select>
  <select name="when">
    <option value="upcoming"<?= $filters['when'] !== 'all' ? ' selected' : '' ?>>Sắp diễn ra</option>
    <option value="all"<?= $filters['when'] === 'all' ? ' selected' : '' ?>>Tất cả thời gian</option>
  </select>
  <select name="sort">
    <?php foreach (EventModel::SORTS as $key => [$label]): ?>
      <option value="<?= e($key) ?>"<?= $filters['sort'] === $key ? ' selected' : '' ?>><?= e($label) ?></option>
    <?php endforeach; ?>
  </select>
  <button type="submit" class="btn btn-primary">Lọc</button>
</form>

<?php if ($result['items'] === []): ?>
  <div class="card"><p class="muted">Không tìm thấy sự kiện phù hợp.</p></div>
<?php else: ?>
  <div class="grid-4">
    <?php foreach ($result['items'] as $event): ?>
      <?php require __DIR__ . '/_card.php'; ?>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php if ($result['pages'] > 1): ?>
  <nav class="pagination">
    <?php for ($p = 1; $p <= $result['pages']; $p++): ?>
      <?php
      $qs = http_build_query(array_filter([
          'q'        => $filters['q'],
          'category' => $filters['category'],
          'when'     => $filters['when'],
          'sort'     => $filters['sort'],
          'page'     => $p,
      ], static fn($v): bool => $v !== '' && $v !== null));
      ?>
      <a class="page-link<?= $p === $result['page'] ? ' active' : '' ?>" href="<?= e(url('/events') . '?' . $qs) ?>"><?= $p ?></a>
    <?php endfor; ?>
  </nav>
<?php endif; ?>
