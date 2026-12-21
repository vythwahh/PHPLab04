<p class="crumb"><a href="<?= e(url('/orders')) ?>">← Đơn hàng</a></p>
<section class="page-head"><h1>Đơn hàng #<?= (int) $order['id'] ?></h1></section>
<div class="checkout">
  <div class="panel table-wrap">
    <table class="table">
      <tr><th>Sản phẩm</th><th>Đơn giá</th><th>SL</th><th class="num">Thành tiền</th></tr>
      <?php foreach ($order['items'] as $it): ?>
        <tr>
          <td><?= e($it['product_name']) ?></td>
          <td><?= money((int) $it['unit_price']) ?></td>
          <td><?= (int) $it['qty'] ?></td>
          <td class="num"><?= money((int) $it['unit_price'] * (int) $it['qty']) ?></td>
        </tr>
      <?php endforeach; ?>
      <tr><td colspan="3">Tạm tính</td><td class="num"><?= money((int) $order['subtotal']) ?></td></tr>
      <tr><td colspan="3">Phí (<?= e($payment?->label() ?? $order['payment_method']) ?>)</td><td class="num"><?= money((int) $order['fee']) ?></td></tr>
      <tr class="sum"><td colspan="3">Tổng cộng</td><td class="num"><?= money((int) $order['total']) ?></td></tr>
    </table>
  </div>
  <aside class="panel">
    <h3>Giao đến</h3>
    <p><b><?= e($order['receiver_name']) ?></b> · <?= e($order['phone']) ?><br><?= e($order['address']) ?></p>
    <h3>Thanh toán</h3>
    <p><?= e($payment ? $payment->instructions((int) $order['id'], (int) $order['total']) : '') ?></p>
    <p class="muted small">Đặt lúc <?= e(date('d/m/Y H:i', strtotime($order['created_at']))) ?></p>
  </aside>
</div>
