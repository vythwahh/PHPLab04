<section class="page-head"><h1>Thanh toán</h1></section>
<?php if (isset($errors['cart'])): ?><div class="alert alert-error"><?= e($errors['cart']) ?></div><?php endif; ?>
<div class="checkout">
  <form class="panel form" method="post" action="<?= e(url('/checkout')) ?>" novalidate>
    <?= Csrf::field() ?>
    <label>Người nhận <input name="receiver_name" value="<?= e($data['receiver_name']) ?>"></label>
    <?php if (isset($errors['receiver_name'])): ?><p class="err"><?= e($errors['receiver_name']) ?></p><?php endif; ?>
    <label>Số điện thoại <input name="phone" value="<?= e($data['phone']) ?>"></label>
    <?php if (isset($errors['phone'])): ?><p class="err"><?= e($errors['phone']) ?></p><?php endif; ?>
    <label>Địa chỉ giao hàng <input name="address" value="<?= e($data['address']) ?>"></label>
    <?php if (isset($errors['address'])): ?><p class="err"><?= e($errors['address']) ?></p><?php endif; ?>
    <p class="label">Phương thức thanh toán</p>
    <?php foreach ($payments as $code => $method): ?>
      <label class="check radio">
        <input type="radio" name="payment" value="<?= e($code) ?>"<?= $data['payment'] === $code ? ' checked' : '' ?>>
        <?= e($method->label()) ?> — phí <?= money($method->fee($subtotal)) ?>
      </label>
    <?php endforeach; ?>
    <?php if (isset($errors['payment'])): ?><p class="err"><?= e($errors['payment']) ?></p><?php endif; ?>
    <div class="actions"><button class="btn">Đặt hàng</button></div>
  </form>
  <aside class="panel">
    <h3>Đơn hàng</h3>
    <?php foreach ($lines as $line): ?>
      <p class="line"><span><?= e($line['product']->name()) ?> × <?= $line['qty'] ?></span><b><?= money($line['subtotal']) ?></b></p>
    <?php endforeach; ?>
    <p class="line total"><span>Tạm tính</span><b><?= money($subtotal) ?></b></p>
    <p class="muted small">Phí phụ thu tính theo phương thức thanh toán bạn chọn.</p>
  </aside>
</div>
