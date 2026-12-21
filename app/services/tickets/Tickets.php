<?php
declare(strict_types=1);

final class Tickets
{
    /** @return array<string, TicketPricing> */
    public static function all(): array
    {
        $list = [new StandardPricing(), new EarlyBirdPricing(), new GroupPricing()];
        return array_combine(array_map(static fn(TicketPricing $p): string => $p->code(), $list), $list);
    }

    public static function find(string $code): ?TicketPricing
    {
        return self::all()[$code] ?? null;
    }

    /** @return TicketPricing[] */
    public static function availableFor(Event $e): array
    {
        return array_values(array_filter(
            self::all(),
            static fn(TicketPricing $p): bool => $p->isAvailable($e)
        ));
    }

    public static function labelOf(string $code): string
    {
        return self::find($code)?->label() ?? $code;
    }
}
