<?php
declare(strict_types=1);

interface PaymentMethod
{
    public function code(): string;
    public function label(): string;
    public function fee(int $subtotal): int;
    public function instructions(int $orderId, int $total): string;
}
