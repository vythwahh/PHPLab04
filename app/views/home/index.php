<section class="hero panel">
  <div>
    <h1>MiniShop — phiên bản MVC</h1>
    <p class="muted">Cùng chức năng MiniShop của PHPLab03, nhưng mọi URL đi qua một front controller, Router chọn Controller, Controller hỏi Model và giao dữ liệu cho View.</p>
    <a class="btn" href="<?= e(url('/products')) ?>">Xem tất cả sản phẩm</a>
  </div>
</section>

<h2>Sản phẩm mới</h2>
<section class="grid">
  <?php foreach ($latest as $p): ?>
    <?php require BASE_PATH . '/app/views/products/_card.php'; ?>
  <?php endforeach; ?>
</section>
