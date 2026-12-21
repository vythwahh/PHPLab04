<?php $me = Auth::user(); ?>
<p class="back-link"><a href="<?= e(url('/events')) ?>">← Sự kiện</a></p>

<article class="detail-card card">
  <div class="detail-media">
    <?php if ($event->image() && is_file(BASE_PATH . '/public/uploads/events/' . basename($event->image()))): ?>
      <img class="detail-cover-img" src="<?= e(asset('uploads/events/' . $event->image())) ?>" alt="<?= e($event->title()) ?>">
    <?php else: ?>
      <div class="detail-cover cover-<?= e($event->category()) ?><?= mb_stripos($event->title(), 'cờ') !== false ? ' cover-chess' : '' ?>">
        <span><?= e($event->bannerText()) ?></span>
      </div>
    <?php endif; ?>
  </div>

  <div class="detail-info">
    <span class="cat-badge cat-<?= e($event->category()) ?>"><?= e($event->categoryLabel()) ?></span>
    <h1><?= e($event->title()) ?></h1>
    <p class="event-meta">📅 <?= e($event->startAtDisplay()) ?> · 📍 <?= e($event->location()) ?></p>
    <p class="detail-price"><?= e($event->priceDisplay()) ?></p>
    <p>Đã đăng ký <strong><?= $event->registered() ?>/<?= $event->capacity() ?></strong> · còn <?= $event->seatsLeft() ?> chỗ</p>
    <p class="detail-desc"><?= nl2br(e($event->description())) ?></p>

    <?php if ($event->hasStarted()): ?>
      <p class="status-ended">Sự kiện đã diễn ra.</p>
    <?php elseif ($myReg !== null): ?>
      <div class="alert alert-success">
        Bạn đã đăng ký sự kiện này (<?= e(Tickets::labelOf((string) $myReg['pricing'])) ?> — <?= e(money((int) $myReg['price_paid'])) ?>).
      </div>
      <a class="btn btn-dark-solid" href="<?= e(url('/my-events')) ?>">Xem trong Sự kiện của tôi</a>
    <?php elseif ($event->isFull()): ?>
      <p class="status-full">Sự kiện đã hết chỗ.</p>
    <?php elseif (!$me): ?>
      <p class="muted">Vui lòng <a href="<?= e(url('/login')) ?>">đăng nhập</a> để đăng ký tham gia.</p>
    <?php else: ?>
      <form method="post" action="<?= e(url('/events/' . $event->id() . '/register')) ?>" class="ticket-form">
        <?= Csrf::field() ?>
        <p class="ticket-heading">Chọn loại vé</p>
        <?php foreach ($tickets as $idx => $pricing): ?>
          <label class="ticket-option">
            <input type="radio" name="ticket" value="<?= e($pricing->code()) ?>"<?= $idx === 0 ? ' checked' : '' ?>>
            <span><?= e($pricing->label()) ?> — <strong><?= e(money($pricing->price($event))) ?></strong></span>
          </label>
        <?php endforeach; ?>
        <button type="submit" class="btn btn-primary">Đăng ký tham gia</button>
      </form>
    <?php endif; ?>

    <?php if ($me?->isAdmin()): ?>
      <div class="admin-actions">
        <a class="btn btn-dark-solid" href="<?= e(url('/events/' . $event->id() . '/attendees')) ?>">Người tham gia (<?= $event->registered() ?>)</a>
        <?php if (!$event->hasStarted()): ?>
          <a class="btn btn-light" href="<?= e(url('/events/' . $event->id() . '/edit')) ?>">Sửa</a>
        <?php endif; ?>
        <form method="post" action="<?= e(url('/events/' . $event->id() . '/delete')) ?>" class="inline" onsubmit="return confirm('Bạn chắc chắn muốn xoá sự kiện này?');">
          <?= Csrf::field() ?>
          <button type="submit" class="btn btn-danger">Xoá</button>
        </form>
      </div>
    <?php endif; ?>
  </div>
</article>
