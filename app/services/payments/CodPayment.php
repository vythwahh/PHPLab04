<?php
declare(strict_types=1);

final class CodPayment implements PaymentMethod
{
    public const FEE = 15_000;
    public const FREE_FROM = 500_000;

    public function code(): string
    {
        return 'cod';
    }

    public function label(): string
    {
        return 'Thanh toán khi nhận hàng (COD)';
    }

    public function fee(int $subtotal): int
    {
        return $subtotal >= self::FREE_FROM ? 0 : self::FEE;
    }

    public function instructions(int $orderId, int $total): string
    {
        return 'Chuẩn bị ' . money($total) . ' để trả cho nhân viên giao hàng.';
    }
}
