<?php
declare(strict_types=1);

final class GroupPricing implements TicketPricing
{
    public function code(): string { return 'group'; }
    public function label(): string { return 'Vé nhóm CLB (−10%)'; }

    public function isAvailable(Event $e): bool
    {
        return $e->price() > 0 && $e->capacity() >= 20;
    }

    public function price(Event $e): int
    {
        return intdiv($e->price() * 90, 100);
    }
}
