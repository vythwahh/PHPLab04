<?php
declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));
date_default_timezone_set('Asia/Ho_Chi_Minh');

require_once BASE_PATH . '/app/core/helpers.php';
require_once BASE_PATH . '/app/models/Event.php';
require_once BASE_PATH . '/app/services/tickets/TicketPricing.php';
require_once BASE_PATH . '/app/services/tickets/StandardPricing.php';
require_once BASE_PATH . '/app/services/tickets/EarlyBirdPricing.php';
require_once BASE_PATH . '/app/services/tickets/GroupPricing.php';
require_once BASE_PATH . '/app/services/tickets/Tickets.php';

function check(bool $ok, string $label): void
{
    echo ($ok ? '[PASS] ' : '[FAIL] ') . $label . "\n";
}

try {
    new Event('Test', 'Mô tả hợp lệ trên 10 ký tự', 'academic', 'Lab 1', new DateTimeImmutable('+10 days'), 0, 10000);
    check(false, 'capacity=0 phải ném InvalidArgumentException');
} catch (InvalidArgumentException $e) {
    check(true, 'capacity=0 bị chặn: ' . $e->getMessage());
}

try {
    new Event('Test', 'Mô tả hợp lệ trên 10 ký tự', 'academic', 'Lab 1', new DateTimeImmutable('+10 days'), 10, -5);
    check(false, 'price=-5 phải ném InvalidArgumentException');
} catch (InvalidArgumentException $e) {
    check(true, 'price=-5 bị chặn: ' . $e->getMessage());
}

[$bad, $errors] = Event::fromInput([
    'title' => 'AB', 'description' => '', 'category' => 'bad',
    'location' => '', 'start_at' => '2020-01-01T10:00', 'capacity' => '0', 'price' => '-5',
]);
check($bad === null && count($errors) === 7, 'fromInput gom đủ 7 lỗi trường');

$hackathon = new Event('Hackathon', 'Mô tả hợp lệ trên 10 ký tự', 'academic', 'Hội trường A', new DateTimeImmutable('+30 days'), 60, 100000);
check(count(Tickets::availableFor($hackathon)) === 3, 'Hackathon (+30 ngày, cap 60, 100k): đủ 3 loại vé');
check(Tickets::find('standard')->price($hackathon) === 100000, 'Standard = 100.000 đ');
check(Tickets::find('early')->price($hackathon) === 80000, 'EarlyBird = 80.000 đ (−20%)');
check(Tickets::find('group')->price($hackathon) === 90000, 'Group = 90.000 đ (−10%)');

$music = new Event('Music Night', 'Mô tả hợp lệ trên 10 ký tự', 'art', 'Sân trường', new DateTimeImmutable('+3 days'), 150, 30000);
check(Tickets::find('early')->isAvailable($music) === false, 'Music Night (+3 ngày): không có vé sớm');

$small = new Event('Workshop nhỏ', 'Mô tả hợp lệ trên 10 ký tự', 'academic', 'Lab 3', new DateTimeImmutable('+10 days'), 10, 20000);
check(Tickets::find('group')->isAvailable($small) === false, 'Workshop nhỏ (cap 10): không có vé nhóm');

$free = new Event('Hiến máu', 'Mô tả hợp lệ trên 10 ký tự', 'volunteer', 'Nhà thi đấu', new DateTimeImmutable('+14 days'), 200, 0);
check(count(Tickets::availableFor($free)) === 1, 'Hiến máu (0 đ): chỉ có 1 loại vé (Standard 0 đ)');
