<?php
declare(strict_types=1);

final class BankTransferPayment implements PaymentMethod
{
    public function code(): string
    {
        return 'bank';
    }

    public function label(): string
    {
        return 'Chuyển khoản ngân hàng';
    }

    public function fee(int $subtotal): int
    {
        return 0;
    }

    public function instructions(int $orderId, int $total): string
    {
        return 'Chuyển ' . money($total) . ' vào tài khoản 0123 456 789 (MiniShop), nội dung: MS' . $orderId . '.';
    }
}
