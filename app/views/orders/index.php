<section class="page-head"><h1><?= e($title) ?></h1></section>
<?php if (!$orders): ?>
  <div class="panel empty">Chưa có đơn hàng nào.</div>
<?php else: ?>
  <div class="panel table-wrap">
    <table class="table">
      <tr><th>Mã đơn</th><?php if (Auth::isAdmin()): ?><th>Khách</th><?php endif; ?><th>Ngày đặt</th><th>Số món</th><th>Thanh toán</th><th class="num">Tổng</th></tr>
      <?php foreach ($orders as $o): ?>
        <tr>
          <td><a href="<?= e(url('/orders/' . $o['id'])) ?>">#<?= (int) $o['id'] ?></a></td>
          <?php if (Auth::isAdmin()): ?><td><?= e($o['username']) ?></td><?php endif; ?>
          <td><?= e(date('d/m/Y H:i', strtotime($o['created_at']))) ?></td>
          <td><?= (int) $o['items'] ?></td>
          <td><?= e(Payments::find($o['payment_method'])?->label() ?? $o['payment_method']) ?></td>
          <td class="num"><?= money((int) $o['total']) ?></td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
<?php endif; ?>
