<?php
declare(strict_types=1);

require __DIR__ . '/../app/models/Product.php';

$p = new Product('Bàn phím cơ K87', 890000, 12);
echo "1) Tạo OK: {$p->name()} - " . number_format($p->price(), 0, ',', '.') . " đ - còn {$p->qty()}\n";

$p->setPrice(850000);
echo "2) Giảm giá qua setter: " . number_format($p->price(), 0, ',', '.') . " đ\n";

try {
    $p->setPrice(-5);
} catch (InvalidArgumentException $ex) {
    echo "3) setPrice(-5) bị chặn: {$ex->getMessage()}\n";
}
echo "   Giá vẫn là: " . number_format($p->price(), 0, ',', '.') . " đ\n";

// $p->price = 0; // bỏ comment dòng này -> Error: Cannot access private property

[$bad, $errors] = Product::fromInput(['name' => 'A', 'price' => 'abc', 'qty' => '-1']);
echo "4) fromInput dữ liệu sai -> object = " . var_export($bad, true) . ", lỗi:\n";
foreach ($errors as $field => $msg) {
    echo "   - {$field}: {$msg}\n";
}
