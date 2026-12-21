<?php
declare(strict_types=1);

final class ImageUploader
{
    private const TYPES = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    public function __construct(
        private string $dir,
        private int $maxBytes,
    ) {}

    public function save(?array $file): ?string
    {
        if ($file === null || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        // Cửa 1
        if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file((string) $file['tmp_name'])) {
            throw new RuntimeException('Upload thất bại (mã lỗi ' . (int) $file['error'] . ').');
        }
        // Cửa 2
        if ((int) $file['size'] > $this->maxBytes) {
            throw new RuntimeException('Ảnh vượt quá ' . intdiv($this->maxBytes, 1024 * 1024) . ' MB.');
        }
        // Cửa 3
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file((string) $file['tmp_name']);
        if (!isset(self::TYPES[$mime])) {
            throw new RuntimeException('Chỉ chấp nhận ảnh JPG, PNG hoặc WEBP.');
        }
        // Cửa 4
        $name = bin2hex(random_bytes(16)) . '.' . self::TYPES[$mime];
        // Cửa 5
        if (!is_dir($this->dir) && !mkdir($this->dir, 0755, true)) {
            throw new RuntimeException('Không tạo được thư mục lưu ảnh.');
        }
        if (!move_uploaded_file((string) $file['tmp_name'], $this->dir . '/' . $name)) {
            throw new RuntimeException('Không lưu được ảnh.');
        }
        return $name;
    }

    public function delete(?string $name): void
    {
        if ($name !== null && $name !== '' && basename($name) === $name) {
            @unlink($this->dir . '/' . $name);
        }
    }
}
