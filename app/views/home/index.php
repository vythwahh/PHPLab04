<section class="hero card">
  <h1>ClubHub — sự kiện của các CLB sinh viên</h1>
  <p class="muted">Xem sự kiện sắp diễn ra, chọn loại vé và đăng ký chỉ với một cú bấm.</p>
  <a class="btn btn-primary" href="<?= e(url('/events')) ?>">Xem tất cả sự kiện</a>
</section>

<section class="section">
  <h2>Sắp diễn ra</h2>
  <?php if ($events === []): ?>
    <div class="card"><p class="muted">Hiện chưa có sự kiện nào sắp diễn ra.</p></div>
  <?php else: ?>
    <div class="grid-3">
      <?php foreach ($events as $event): ?>
        <?php require BASE_PATH . '/app/views/events/_card.php'; ?>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>
