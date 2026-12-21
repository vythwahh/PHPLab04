<section class="page-head">
  <h1>Sự kiện của tôi</h1>
</section>

<div class="card table-wrap">
  <?php if ($rows === []): ?>
    <p class="muted pad-empty">Bạn chưa đăng ký sự kiện nào. <a href="<?= e(url('/events')) ?>">Khám phá sự kiện</a>.</p>
  <?php else: ?>
    <table class="data-table">
      <thead>
        <tr>
          <th>Sự kiện</th>
          <th>Thời gian</th>
          <th>Địa điểm</th>
          <th>Loại vé</th>
          <th>Giá</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $r): ?>
          <?php $started = new DateTimeImmutable((string) $r['start_at']) <= new DateTimeImmutable(); ?>
          <tr>
            <td><a href="<?= e(url('/events/' . (int) $r['event_id'])) ?>"><?= e($r['title']) ?></a></td>
            <td><?= e(format_datetime_vn((string) $r['start_at'])) ?></td>
            <td><?= e($r['location']) ?></td>
            <td><?= e(Tickets::labelOf((string) $r['pricing'])) ?></td>
            <td><?= e(money((int) $r['price_paid'])) ?></td>
            <td class="text-right">
              <?php if ($started): ?>
                <span class="muted small">Đã diễn ra</span>
              <?php else: ?>
                <form method="post" action="<?= e(url('/registrations/' . (int) $r['id'] . '/cancel')) ?>" class="inline" onsubmit="return confirm('Huỷ đăng ký sự kiện này?');">
                  <?= Csrf::field() ?>
                  <button type="submit" class="btn btn-danger btn-sm">Huỷ</button>
                </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>
