<?php
declare(strict_types=1);

final class Event
{
    public const CATEGORIES = [
        'academic'  => 'Học thuật',
        'sport'     => 'Thể thao',
        'art'       => 'Văn nghệ',
        'volunteer' => 'Tình nguyện',
    ];

    public const MIN_CAPACITY = 1;
    public const MAX_CAPACITY = 1000;
    public const MAX_PRICE    = 1_000_000;

    private string $title;
    private string $description;
    private string $category;
    private string $location;
    private DateTimeImmutable $startAt;
    private int $capacity;
    private int $price;

    public function __construct(
        string $title,
        string $description,
        string $category,
        string $location,
        DateTimeImmutable $startAt,
        int $capacity,
        int $price,
        bool $mustBeFuture = true,
        int $minRegistered = 0,
        private ?int $id = null,
        private ?string $image = null,
        private ?int $createdBy = null,
        private int $registered = 0,
    ) {
        $this->setTitle($title);
        $this->setDescription($description);
        $this->setCategory($category);
        $this->setLocation($location);
        $this->setStartAt($startAt, $mustBeFuture);
        $this->setCapacity($capacity, $minRegistered);
        $this->setPrice($price);
    }

    public static function fromRow(array $row): self
    {
        $dt = DateTimeImmutable::createFromFormat('Y-m-d H:i:s', (string) $row['start_at'])
            ?: new DateTimeImmutable((string) $row['start_at']);

        return new self(
            title: (string) $row['title'],
            description: (string) $row['description'],
            category: (string) $row['category'],
            location: (string) $row['location'],
            startAt: $dt,
            capacity: (int) $row['capacity'],
            price: (int) $row['price'],
            mustBeFuture: false,
            minRegistered: 0,
            id: isset($row['id']) ? (int) $row['id'] : null,
            image: isset($row['image']) && $row['image'] !== '' ? (string) $row['image'] : null,
            createdBy: isset($row['created_by']) ? (int) $row['created_by'] : null,
            registered: (int) ($row['registered'] ?? 0),
        );
    }

    /** @return array{0: ?Event, 1: array<string, string>, 2: array<string, string>} */
    public static function fromInput(
        array $input,
        int $minRegistered = 0,
        ?int $id = null,
        ?string $image = null,
        ?int $createdBy = null,
    ): array {
        $data = [
            'title'       => (string) ($input['title'] ?? ''),
            'description' => (string) ($input['description'] ?? ''),
            'category'    => (string) ($input['category'] ?? ''),
            'location'    => (string) ($input['location'] ?? ''),
            'start_at'    => (string) ($input['start_at'] ?? ''),
            'capacity'    => (string) ($input['capacity'] ?? ''),
            'price'       => (string) ($input['price'] ?? '0'),
        ];

        $errors = [];

        $title = trim($data['title']);
        if ($err = self::titleError($title)) {
            $errors['title'] = $err;
        }

        $description = trim($data['description']);
        if ($err = self::descriptionError($description)) {
            $errors['description'] = $err;
        }

        $category = $data['category'];
        if ($err = self::categoryError($category)) {
            $errors['category'] = $err;
        }

        $location = trim($data['location']);
        if ($err = self::locationError($location)) {
            $errors['location'] = $err;
        }

        $startAt = null;
        $rawDt = trim($data['start_at']);
        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $rawDt);
        $lastErr = DateTimeImmutable::getLastErrors();
        if ($parsed === false || ($lastErr !== false && ($lastErr['warning_count'] > 0 || $lastErr['error_count'] > 0))) {
            $errors['start_at'] = 'Ngày giờ không hợp lệ.';
        } elseif ($err = self::startAtError($parsed, true)) {
            $errors['start_at'] = $err;
        } else {
            $startAt = $parsed;
        }

        $capacity = filter_var(trim($data['capacity']), FILTER_VALIDATE_INT);
        if ($capacity === false) {
            $errors['capacity'] = 'Sức chứa từ 1 đến 1.000 người.';
        } elseif ($err = self::capacityError($capacity, $minRegistered)) {
            $errors['capacity'] = $err;
        }

        $price = filter_var(trim($data['price']), FILTER_VALIDATE_INT);
        if ($price === false) {
            $errors['price'] = 'Giá vé từ 0 đến 1.000.000 đ.';
        } elseif ($err = self::priceError($price)) {
            $errors['price'] = $err;
        }

        if ($errors !== [] || $startAt === null) {
            return [null, $errors, $data];
        }

        $event = new self(
            title: $title,
            description: $description,
            category: $category,
            location: $location,
            startAt: $startAt,
            capacity: $capacity,
            price: $price,
            mustBeFuture: true,
            minRegistered: $minRegistered,
            id: $id,
            image: $image,
            createdBy: $createdBy,
            registered: $minRegistered,
        );

        return [$event, [], $data];
    }

    public function id(): ?int { return $this->id; }
    public function title(): string { return $this->title; }
    public function description(): string { return $this->description; }
    public function category(): string { return $this->category; }
    public function location(): string { return $this->location; }
    public function startAt(): DateTimeImmutable { return $this->startAt; }
    public function capacity(): int { return $this->capacity; }
    public function price(): int { return $this->price; }
    public function image(): ?string { return $this->image; }
    public function createdBy(): ?int { return $this->createdBy; }
    public function registered(): int { return $this->registered; }

    public function setTitle(string $v): void
    {
        $v = trim($v);
        if ($err = self::titleError($v)) {
            throw new InvalidArgumentException($err);
        }
        $this->title = $v;
    }

    public function setDescription(string $v): void
    {
        $v = trim($v);
        if ($err = self::descriptionError($v)) {
            throw new InvalidArgumentException($err);
        }
        $this->description = $v;
    }

    public function setCategory(string $v): void
    {
        if ($err = self::categoryError($v)) {
            throw new InvalidArgumentException($err);
        }
        $this->category = $v;
    }

    public function setLocation(string $v): void
    {
        $v = trim($v);
        if ($err = self::locationError($v)) {
            throw new InvalidArgumentException($err);
        }
        $this->location = $v;
    }

    public function setStartAt(DateTimeImmutable $dt, bool $mustBeFuture = true): void
    {
        if ($err = self::startAtError($dt, $mustBeFuture)) {
            throw new InvalidArgumentException($err);
        }
        $this->startAt = $dt;
    }

    public function setCapacity(int $cap, int $minRegistered = 0): void
    {
        if ($err = self::capacityError($cap, $minRegistered)) {
            throw new InvalidArgumentException($err);
        }
        $this->capacity = $cap;
    }

    public function setPrice(int $price): void
    {
        if ($err = self::priceError($price)) {
            throw new InvalidArgumentException($err);
        }
        $this->price = $price;
    }

    public function setImage(?string $image): void
    {
        $this->image = $image;
    }

    public function seatsLeft(): int
    {
        return max(0, $this->capacity - $this->registered);
    }

    public function isFull(): bool
    {
        return $this->registered >= $this->capacity;
    }

    public function hasStarted(): bool
    {
        return $this->startAt <= new DateTimeImmutable();
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? $this->category;
    }

    public function priceDisplay(): string
    {
        return $this->price === 0 ? 'Miễn phí' : money($this->price);
    }

    public function startAtDisplay(): string
    {
        return $this->startAt->format('d/m/Y H:i');
    }

    public function startAtLocal(): string
    {
        return $this->startAt->format('Y-m-d\TH:i');
    }

    public function startAtDb(): string
    {
        return $this->startAt->format('Y-m-d H:i:s');
    }

    public function bannerText(): string
    {
        return match ($this->category) {
            'art'       => 'MUSIC NIGHT',
            'sport'     => mb_stripos($this->title, 'cờ') !== false ? 'CHESS' : 'FOOTBALL',
            'volunteer' => 'VOLUNTEER',
            default     => mb_stripos($this->title, 'hackathon') !== false ? 'HACKATHON' : 'WORKSHOP',
        };
    }

    private static function titleError(string $v): ?string
    {
        $len = mb_strlen($v);
        return $len < 3 || $len > 150 ? 'Tên sự kiện dài 3–150 ký tự.' : null;
    }

    private static function descriptionError(string $v): ?string
    {
        $len = mb_strlen($v);
        return $len < 10 || $len > 2000 ? 'Mô tả dài 10–2000 ký tự.' : null;
    }

    private static function categoryError(string $v): ?string
    {
        return isset(self::CATEGORIES[$v]) ? null : 'Hãy chọn loại sự kiện.';
    }

    private static function locationError(string $v): ?string
    {
        $len = mb_strlen($v);
        return $len < 3 || $len > 150 ? 'Địa điểm dài 3–150 ký tự.' : null;
    }

    private static function startAtError(DateTimeImmutable $dt, bool $mustBeFuture): ?string
    {
        return $mustBeFuture && $dt <= new DateTimeImmutable() ? 'Thời gian bắt đầu phải ở tương lai.' : null;
    }

    private static function capacityError(int $cap, int $minRegistered): ?string
    {
        if ($cap < self::MIN_CAPACITY || $cap > self::MAX_CAPACITY) {
            return 'Sức chứa từ 1 đến 1.000 người.';
        }
        if ($cap < $minRegistered) {
            return "Sức chứa không được nhỏ hơn số người đã đăng ký ({$minRegistered}).";
        }
        return null;
    }

    private static function priceError(int $price): ?string
    {
        return $price < 0 || $price > self::MAX_PRICE ? 'Giá vé từ 0 đến 1.000.000 đ.' : null;
    }
}
