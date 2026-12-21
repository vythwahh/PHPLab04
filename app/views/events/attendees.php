<p class="back-link"><a href="<?= e(url('/events/' . $event->id())) ?>">← <?= e($event->title()) ?></a></p>

<section class="page-head">
  <h1>Người tham gia</h1>
  <p class="muted"><?= $event->registered() ?>/<?= $event->capacity() ?> chỗ · Doanh thu vé <strong><?= e(money($revenue)) ?></strong></p>
</section>

<div class="card table-wrap">
  <?php if ($rows === []): ?>
    <p class="muted pad-empty">Chưa có sinh viên nào đăng ký sự kiện này.</p>
  <?php else: ?>
    <table class="data-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Họ tên</th>
          <th>Username</th>
          <th>Email</th>
          <th>Loại vé</th>
          <th>Giá</th>
          <th>Đăng ký lúc</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $i => $r): ?>
          <tr>
            <td><?= $i + 1 ?></td>
            <td><?= e($r['full_name']) ?></td>
            <td><?= e($r['username']) ?></td>
            <td><?= e($r['email']) ?></td>
            <td><?= e(Tickets::labelOf((string) $r['pricing'])) ?></td>
            <td><?= e(money((int) $r['price_paid'])) ?></td>
            <td><?= e(format_datetime_vn((string) $r['created_at'])) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>
