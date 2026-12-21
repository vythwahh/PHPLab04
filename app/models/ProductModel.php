<?php
declare(strict_types=1);

final class ProductModel extends Model
{
    protected static string $table = 'products';

    public const SORTS = [
        'newest'     => ['Mới nhất', 'id DESC'],
        'price_asc'  => ['Giá tăng dần', 'price ASC'],
        'price_desc' => ['Giá giảm dần', 'price DESC'],
        'name'       => ['Tên A–Z', 'name ASC'],
    ];

    /** @return array{items: Product[], total: int, page: int, pages: int} */
    public function search(string $q, string $sort, int $page, int $perPage): array
    {
        $order  = (self::SORTS[$sort] ?? self::SORTS['newest'])[1];
        $where  = '';
        $params = [];

        if ($q !== '') {
            $where = 'WHERE name LIKE :q';
            $params[':q'] = '%' . $q . '%';
        }

        $count = $this->db->prepare("SELECT COUNT(*) FROM products {$where}");
        $count->execute($params);
        $total = (int) $count->fetchColumn();

        $pages = max(1, (int) ceil($total / $perPage));
        $page  = min(max(1, $page), $pages);

        $stmt = $this->db->prepare("SELECT * FROM products {$where} ORDER BY {$order} LIMIT :limit OFFSET :offset");
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', ($page - 1) * $perPage, PDO::PARAM_INT);
        $stmt->execute();

        $items = array_map([Product::class, 'fromRow'], $stmt->fetchAll());
        return ['items' => $items, 'total' => $total, 'page' => $page, 'pages' => $pages];
    }

    /** @return Product[] */
    public function latest(int $limit): array
    {
        $stmt = $this->db->prepare('SELECT * FROM products WHERE qty > 0 ORDER BY id DESC LIMIT ?');
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return array_map([Product::class, 'fromRow'], $stmt->fetchAll());
    }

    public function find(int $id): ?Product
    {
        $row = $this->findRow($id);
        return $row ? Product::fromRow($row) : null;
    }

    /** @param int[] $ids @return array<int, Product> */
    public function findMany(array $ids): array
    {
        if (!$ids) {
            return [];
        }
        $marks = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $this->db->prepare("SELECT * FROM products WHERE id IN ({$marks})");
        $stmt->execute(array_values($ids));
        $result = [];
        foreach ($stmt->fetchAll() as $row) {
            $result[(int) $row['id']] = Product::fromRow($row);
        }
        return $result;
    }

    public function create(Product $p, int $userId): int
    {
        $stmt = $this->db->prepare('INSERT INTO products (name, price, qty, image, created_by) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$p->name(), $p->price(), $p->qty(), $p->image(), $userId]);
        return (int) $this->db->lastInsertId();
    }

    public function update(Product $p): void
    {
        $stmt = $this->db->prepare('UPDATE products SET name = ?, price = ?, qty = ?, image = ? WHERE id = ?');
        $stmt->execute([$p->name(), $p->price(), $p->qty(), $p->image(), $p->id()]);
    }
}
