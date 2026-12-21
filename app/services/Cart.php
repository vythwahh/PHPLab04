<?php
declare(strict_types=1);

final class Cart
{
    private const KEY = 'cart';
    public const MAX_PER_ITEM = 10;

    /** @return array<int, int> */
    public function items(): array
    {
        return $_SESSION[self::KEY] ?? [];
    }

    public function add(int $productId, int $qty = 1): void
    {
        $current = $this->items()[$productId] ?? 0;
        $this->set($productId, $current + $qty);
    }

    public function set(int $productId, int $qty): void
    {
        $qty = min(max(0, $qty), self::MAX_PER_ITEM);
        if ($qty === 0) {
            unset($_SESSION[self::KEY][$productId]);
            return;
        }
        $_SESSION[self::KEY][$productId] = $qty;
    }

    public function clear(): void
    {
        unset($_SESSION[self::KEY]);
    }

    public function count(): int
    {
        return array_sum($this->items());
    }

    /** @return array<int, array{product: Product, qty: int, subtotal: int}> */
    public function lines(ProductModel $products): array
    {
        if (!$this->items()) {
            return [];
        }
        $found = $products->findMany(array_keys($this->items()));
        $lines = [];
        foreach ($this->items() as $id => $qty) {
            if (isset($found[$id])) {
                $p = $found[$id];
                $lines[$id] = ['product' => $p, 'qty' => $qty, 'subtotal' => $p->price() * $qty];
            }
        }
        return $lines;
    }
}
