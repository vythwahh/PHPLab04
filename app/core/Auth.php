<?php
declare(strict_types=1);

final class Auth
{
    private static ?User $user = null;
    private static bool $loaded = false;

    public static function user(): ?User
    {
        if (!self::$loaded) {
            self::$loaded = true;
            $id = $_SESSION['user_id'] ?? null;
            self::$user = $id ? (new UserModel())->find((int) $id) : null;
        }
        return self::$user;
    }

    public static function isAdmin(): bool
    {
        return self::user()?->isAdmin() ?? false;
    }

    public static function login(User $user): void
    {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user->id;
        self::$user = $user;
        self::$loaded = true;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_regenerate_id(true);
        self::$user = null;
        self::$loaded = true;
    }

    public static function requireLogin(): User
    {
        $user = self::user();
        if ($user === null) {
            Flash::set('error', 'Vui lòng đăng nhập để tiếp tục.');
            header('Location: ' . url('/login'), true, 303);
            exit;
        }
        return $user;
    }

    public static function requireRole(string $role): User
    {
        $user = self::requireLogin();
        if ($user->role !== $role) {
            abort(403, "Trang này chỉ dành cho {$role}.");
        }
        return $user;
    }
}
