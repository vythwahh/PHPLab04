<?php
declare(strict_types=1);

final class UserModel extends Model
{
    protected static string $table = 'users';

    public function find(int $id): ?User
    {
        $row = $this->findRow($id);
        return $row ? User::fromRow($row) : null;
    }

    /** Sai username hay sai mật khẩu đều trả null. */
    public function attempt(string $username, string $password): ?User
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE username = ?');
        $stmt->execute([$username]);
        $row = $stmt->fetch();
        return $row && password_verify($password, (string) $row['password_hash'])
            ? User::fromRow($row)
            : null;
    }

    /** @return array<string, string> lỗi trùng theo trường */
    public function duplicates(string $username, string $email): array
    {
        $stmt = $this->db->prepare('SELECT username, email FROM users WHERE username = ? OR email = ?');
        $stmt->execute([$username, $email]);
        $errors = [];
        foreach ($stmt->fetchAll() as $row) {
            if (strcasecmp((string) $row['username'], $username) === 0) {
                $errors['username'] = 'Username đã được sử dụng.';
            }
            if (strcasecmp((string) $row['email'], $email) === 0) {
                $errors['email'] = 'Email đã được sử dụng.';
            }
        }
        return $errors;
    }

    /** Role KHÔNG nhận từ form: tài khoản tự đăng ký luôn là user. */
    public function create(string $username, string $email, string $fullName, string $password): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO users (username, email, full_name, password_hash, role) VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([$username, $email, $fullName, password_hash($password, PASSWORD_DEFAULT), 'user']);
        return (int) $this->db->lastInsertId();
    }
}
