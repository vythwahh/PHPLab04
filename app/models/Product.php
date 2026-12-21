<?php
declare(strict_types=1);

final class Product
{
    public const MIN_PRICE = 1_000;
    public const MAX_PRICE = 1_000_000_000;
    public const MAX_QTY   = 100_000;

    private string $name;
    private int $price;
    private int $qty;

    public function __construct(
        string $name,
        int $price,
        int $qty = 0,
        private ?int $id = null,
        private ?string $image = null,
    ) {
        $this->setName($name);
        $this->setPrice($price);
        $this->setQty($qty);
    }

    public static function fromRow(array $row): self
    {
        return new self($row['name'], (int) $row['price'], (int) $row['qty'], (int) $row['id'], $row['image']);
    }

    public static function fromInput(array $input, ?int $id = null, ?string $image = null): array
    {
        $name  = trim((string) ($input['name'] ?? ''));
        $price = filter_var($input['price'] ?? null, FILTER_VALIDATE_INT);
        $qty   = filter_var($input['qty'] ?? null, FILTER_VALIDATE_INT);

        $errors = array_filter([
            'name'  => self::nameError($name),
            'price' => $price === false ? 'Giá phải là số nguyên.' : self::priceError($price),
            'qty'   => $qty === false ? 'Số lượng phải là số nguyên.' : self::qtyError($qty),
        ]);

        if ($errors) {
            return [null, $errors];
        }
        return [new self($name, $price, $qty, $id, $image), []];
    }

    public function id(): ?int      { return $this->id; }
    public function name(): string  { return $this->name; }
    public function price(): int    { return $this->price; }
    public function qty(): int      { return $this->qty; }
    public function image(): ?string { return $this->image; }
    public function inStock(): bool { return $this->qty > 0; }

    public function setName(string $name): void
    {
        if ($error = self::nameError($name)) {
            throw new InvalidArgumentException($error);
        }
        $this->name = $name;
    }

    public function setPrice(int $price): void
    {
        if ($error = self::priceError($price)) {
            throw new InvalidArgumentException($error);
        }
        $this->price = $price;
    }

    public function setQty(int $qty): void
    {
        if ($error = self::qtyError($qty)) {
            throw new InvalidArgumentException($error);
        }
        $this->qty = $qty;
    }

    public function setImage(?string $image): void
    {
        $this->image = $image;
    }

    private static function nameError(string $name): ?string
    {
        $len = mb_strlen($name);
        return $len < 2 || $len > 120 ? 'Tên sản phẩm dài 2-120 ký tự.' : null;
    }

    private static function priceError(int $price): ?string
    {
        return $price < self::MIN_PRICE || $price > self::MAX_PRICE
            ? 'Giá từ 1.000 đến 1.000.000.000 đ.' : null;
    }

    private static function qtyError(int $qty): ?string
    {
        return $qty < 0 || $qty > self::MAX_QTY ? 'Số lượng từ 0 đến 100.000.' : null;
    }
}
