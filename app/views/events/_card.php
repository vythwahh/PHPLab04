<?php /** @var Event $event */ ?>
<a class="event-card card" href="<?= e(url('/events/' . $event->id())) ?>">
  <?php if ($event->image() && is_file(BASE_PATH . '/public/uploads/events/' . basename($event->image()))): ?>
    <img class="event-cover-img" src="<?= e(asset('uploads/events/' . $event->image())) ?>" alt="<?= e($event->title()) ?>">
  <?php else: ?>
    <div class="event-cover cover-<?= e($event->category()) ?><?= mb_stripos($event->title(), 'cờ') !== false ? ' cover-chess' : '' ?>">
      <span><?= e($event->bannerText()) ?></span>
    </div>
  <?php endif; ?>
  <div class="event-body">
    <span class="cat-badge cat-<?= e($event->category()) ?>"><?= e($event->categoryLabel()) ?></span>
    <h3><?= e($event->title()) ?></h3>
    <p class="event-meta">📅 <?= e($event->startAtDisplay()) ?> · 📍 <?= e($event->location()) ?></p>
    <p class="event-price"><?= e($event->priceDisplay()) ?></p>
    <?php if ($event->hasStarted()): ?>
      <p class="muted small">Đã diễn ra</p>
    <?php elseif ($event->isFull()): ?>
      <p class="status-full">Hết chỗ</p>
    <?php else: ?>
      <p class="muted small">Còn <?= $event->seatsLeft() ?>/<?= $event->capacity() ?> chỗ</p>
    <?php endif; ?>
  </div>
</a>
