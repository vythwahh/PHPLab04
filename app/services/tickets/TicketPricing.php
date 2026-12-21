<?php
declare(strict_types=1);

interface TicketPricing
{
    public function code(): string;
    public function label(): string;
    public function isAvailable(Event $e): bool;
    public function price(Event $e): int;
}
