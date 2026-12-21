<section class="page-head"><h1>Giỏ hàng</h1></section>
<?php if (!$lines): ?>
  <div class="panel empty">Giỏ hàng đang trống. <a href="<?= e(url('/products')) ?>">Chọn sản phẩm</a></div>
<?php else: ?>
  <form method="post" action="<?= e(url('/cart/update')) ?>" class="panel table-wrap">
    <?= Csrf::field() ?>
    <table class="table">
      <tr><th>Sản phẩm</th><th>Đơn giá</th><th>Số lượng</th><th class="num">Thành tiền</th></tr>
      <?php foreach ($lines as $id => $line): ?>
        <tr>
          <td><a href="<?= e(url('/products/' . $id)) ?>"><?= e($line['product']->name()) ?></a></td>
          <td><?= money($line['product']->price()) ?></td>
          <td><input class="qty" type="number" name="qty[<?= $id ?>]" value="<?= $line['qty'] ?>" min="0" max="<?= Cart::MAX_PER_ITEM ?>"></td>
          <td class="num"><?= money($line['subtotal']) ?></td>
        </tr>
      <?php endforeach; ?>
      <tr class="sum"><td colspan="3">Tạm tính</td><td class="num"><?= money($subtotal) ?></td></tr>
    </table>
    <div class="actions pad">
      <button class="btn ghost">Cập nhật giỏ (số lượng 0 = bỏ)</button>
      <a class="btn" href="<?= e(url('/checkout')) ?>">Thanh toán →</a>
    </div>
  </form>
<?php endif; ?>
