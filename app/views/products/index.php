<section class="page-head">
  <div>
    <h1>Danh sách sản phẩm</h1>
    <p class="muted"><?= (int) $total ?> sản phẩm<?= $q !== '' ? ' khớp với "' . e($q) . '"' : '' ?></p>
  </div>
  <?php if (Auth::isAdmin()): ?>
    <a class="btn" href="<?= e(url('/products/create')) ?>">+ Thêm sản phẩm</a>
  <?php endif; ?>
</section>

<form class="panel toolbar" method="get" action="<?= e(url('/products')) ?>">
  <input type="search" name="q" value="<?= e($q) ?>" placeholder="Tìm theo tên sản phẩm...">
  <select name="sort">
    <?php foreach (ProductModel::SORTS as $key => [$label]): ?>
      <option value="<?= e($key) ?>"<?= $sort === $key ? ' selected' : '' ?>><?= e($label) ?></option>
    <?php endforeach; ?>
  </select>
  <button class="btn">Tìm</button>
  <?php if ($q !== ''): ?><a class="btn ghost" href="<?= e(url('/products')) ?>">Xoá lọc</a><?php endif; ?>
</form>

<?php if (!$items): ?>
  <div class="panel empty">Không tìm thấy sản phẩm nào.</div>
<?php else: ?>
  <section class="grid">
    <?php foreach ($items as $p): ?>
      <?php require __DIR__ . '/_card.php'; ?>
    <?php endforeach; ?>
  </section>

  <?php if ($pages > 1): ?>
    <nav class="pager">
      <?php for ($i = 1; $i <= $pages; $i++): ?>
        <a class="<?= $i === $page ? 'current' : '' ?>" href="<?= e(url('/products') . '?' . http_build_query(['q' => $q, 'sort' => $sort, 'page' => $i])) ?>"><?= $i ?></a>
      <?php endfor; ?>
    </nav>
  <?php endif; ?>
<?php endif; ?>
