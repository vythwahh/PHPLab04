<?php
declare(strict_types=1);

final class User
{
    public function __construct(
        public readonly int $id,
        public readonly string $username,
        public readonly string $email,
        public readonly string $fullName,
        public readonly string $role,
    ) {}

    public static function fromRow(array $row): self
    {
        return new self(
            (int) $row['id'],
            (string) $row['username'],
            (string) $row['email'],
            (string) $row['full_name'],
            (string) $row['role'],
        );
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function initial(): string
    {
        return mb_strtoupper(mb_substr($this->fullName, 0, 1));
    }
}
