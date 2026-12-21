<?php
declare(strict_types=1);

final class OrderModel extends Model
{
    protected static string $table = 'orders';

    /**
     * @param array{receiver_name: string, phone: string, address: string} $shipping
     * @param array<int, array{product: Product, qty: int}> $lines
     */
    public function place(int $userId, array $lines, array $shipping, PaymentMethod $payment): int
    {
        $subtotal = array_sum(array_map(fn($l) => $l['product']->price() * $l['qty'], $lines));
        $fee = $payment->fee($subtotal);

        $this->db->beginTransaction();
        try {
            $stock = $this->db->prepare('UPDATE products SET qty = qty - ? WHERE id = ? AND qty >= ?');
            foreach ($lines as $line) {
                $stock->execute([$line['qty'], $line['product']->id(), $line['qty']]);
                if ($stock->rowCount() !== 1) {
                    throw new DomainException('Sản phẩm ' . $line['product']->name() . ' không đủ hàng.');
                }
            }

            $stmt = $this->db->prepare(
                'INSERT INTO orders (user_id, receiver_name, phone, address, payment_method, subtotal, fee, total)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $userId,
                $shipping['receiver_name'],
                $shipping['phone'],
                $shipping['address'],
                $payment->code(),
                $subtotal,
                $fee,
                $subtotal + $fee,
            ]);
            $orderId = (int) $this->db->lastInsertId();

            $item = $this->db->prepare(
                'INSERT INTO order_items (order_id, product_id, product_name, unit_price, qty)
                 VALUES (?, ?, ?, ?, ?)'
            );
            foreach ($lines as $line) {
                $p = $line['product'];
                $item->execute([$orderId, $p->id(), $p->name(), $p->price(), $line['qty']]);
            }

            $this->db->commit();
            return $orderId;
        } catch (Throwable $ex) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $ex;
        }
    }

    public function find(int $id): ?array
    {
        $order = $this->findRow($id);
        if (!$order) {
            return null;
        }
        $stmt = $this->db->prepare('SELECT * FROM order_items WHERE order_id = ? ORDER BY id');
        $stmt->execute([$id]);
        $order['items'] = $stmt->fetchAll();
        return $order;
    }

    public function listFor(User $user): array
    {
        $sql = 'SELECT o.*, u.username, (SELECT SUM(qty) FROM order_items WHERE order_id = o.id) AS items
                FROM orders o JOIN users u ON u.id = o.user_id';
        if ($user->isAdmin()) {
            return $this->db->query($sql . ' ORDER BY o.id DESC')->fetchAll();
        }
        $stmt = $this->db->prepare($sql . ' WHERE o.user_id = ? ORDER BY o.id DESC');
        $stmt->execute([$user->id]);
        return $stmt->fetchAll();
    }
}
