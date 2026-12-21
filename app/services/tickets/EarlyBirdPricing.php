<?php
declare(strict_types=1);

final class EarlyBirdPricing implements TicketPricing
{
    public function code(): string { return 'early'; }
    public function label(): string { return 'Vé sớm (−20%)'; }

    public function isAvailable(Event $e): bool
    {
        return $e->price() > 0 && new DateTimeImmutable() <= $e->startAt()->modify('-7 days');
    }

    public function price(Event $e): int
    {
        return intdiv($e->price() * 80, 100);
    }
}
