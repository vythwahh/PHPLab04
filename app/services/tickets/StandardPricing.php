<?php
declare(strict_types=1);

final class StandardPricing implements TicketPricing
{
    public function code(): string { return 'standard'; }
    public function label(): string { return 'Vé thường'; }
    public function isAvailable(Event $e): bool { return true; }
    public function price(Event $e): int { return $e->price(); }
}
