<?php
declare(strict_types=1);

final class EventModel extends Model
{
    protected static string $table = 'events';

    public const SORTS = [
        'soon'      => ['Sắp diễn ra', 'e.start_at ASC, e.id ASC'],
        'newest'    => ['Mới đăng', 'e.created_at DESC, e.id DESC'],
        'price_asc' => ['Giá vé tăng', 'e.price ASC, e.start_at ASC'],
    ];

    /** @return Event[] */
    public function upcoming(int $limit = 3): array
    {
        $sql = 'SELECT e.*, (SELECT COUNT(*) FROM registrations r WHERE r.event_id = e.id) AS registered
                FROM events e
                WHERE e.start_at > NOW()
                ORDER BY e.start_at ASC, e.id ASC
                LIMIT ?';
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return array_map([Event::class, 'fromRow'], $stmt->fetchAll());
    }

    /** @return array{items: Event[], total: int, pages: int, page: int} */
    public function search(array $filters, int $perPage = 6): array
    {
        $q        = trim((string) ($filters['q'] ?? ''));
        $category = (string) ($filters['category'] ?? '');
        $when     = (string) ($filters['when'] ?? 'upcoming');
        $sort     = (string) ($filters['sort'] ?? 'soon');
        $page     = max(1, (int) ($filters['page'] ?? 1));

        $where  = [];
        $params = [];

        if ($when !== 'all') {
            $where[] = 'e.start_at > NOW()';
        }
        if ($category !== '' && isset(Event::CATEGORIES[$category])) {
            $where[]  = 'e.category = ?';
            $params[] = $category;
        }
        if ($q !== '') {
            $where[]  = '(e.title LIKE ? OR e.location LIKE ?)';
            $like     = '%' . $q . '%';
            $params[] = $like;
            $params[] = $like;
        }

        $whereSql = $where !== [] ? 'WHERE ' . implode(' AND ', $where) : '';
        $orderBy  = (self::SORTS[$sort] ?? self::SORTS['soon'])[1];

        $cntStmt = $this->db->prepare("SELECT COUNT(*) FROM events e {$whereSql}");
        $cntStmt->execute($params);
        $total = (int) $cntStmt->fetchColumn();

        $pages  = max(1, (int) ceil($total / $perPage));
        $page   = min($page, $pages);
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT e.*, (SELECT COUNT(*) FROM registrations r WHERE r.event_id = e.id) AS registered
                FROM events e
                {$whereSql}
                ORDER BY {$orderBy}
                LIMIT ? OFFSET ?";
        $stmt = $this->db->prepare($sql);
        $idx  = 1;
        foreach ($params as $p) {
            $stmt->bindValue($idx++, $p, PDO::PARAM_STR);
        }
        $stmt->bindValue($idx++, $perPage, PDO::PARAM_INT);
        $stmt->bindValue($idx, $offset, PDO::PARAM_INT);
        $stmt->execute();

        $items = array_map([Event::class, 'fromRow'], $stmt->fetchAll());
        return ['items' => $items, 'total' => $total, 'pages' => $pages, 'page' => $page];
    }

    public function findEvent(int $id): ?Event
    {
        $sql = 'SELECT e.*, (SELECT COUNT(*) FROM registrations r WHERE r.event_id = e.id) AS registered
                FROM events e
                WHERE e.id = ?
                LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ? Event::fromRow($row) : null;
    }

    public function insert(Event $event, int $createdBy): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO events (title, description, category, location, start_at, capacity, price, image, created_by)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $event->title(),
            $event->description(),
            $event->category(),
            $event->location(),
            $event->startAtDb(),
            $event->capacity(),
            $event->price(),
            $event->image(),
            $createdBy,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function updateEvent(Event $event): void
    {
        $stmt = $this->db->prepare(
            'UPDATE events
             SET title = ?, description = ?, category = ?, location = ?, start_at = ?, capacity = ?, price = ?, image = ?
             WHERE id = ?'
        );
        $stmt->execute([
            $event->title(),
            $event->description(),
            $event->category(),
            $event->location(),
            $event->startAtDb(),
            $event->capacity(),
            $event->price(),
            $event->image(),
            $event->id(),
        ]);
    }
}
