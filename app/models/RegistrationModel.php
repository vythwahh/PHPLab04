<?php
declare(strict_types=1);

final class RegistrationModel extends Model
{
    protected static string $table = 'registrations';

    /** @return array{id: int, pricing: TicketPricing, price_paid: int} */
    public function register(int $eventId, int $userId, string $ticketCode): array
    {
        $pricing = Tickets::find($ticketCode);
        if ($pricing === null) {
            throw new DomainException('Loại vé không hợp lệ.');
        }

        $this->db->beginTransaction();
        try {
            // Khoá dòng sự kiện trong transaction để chống vượt sức chứa khi đăng ký đồng thời
            $stmt = $this->db->prepare('SELECT * FROM events WHERE id = ? FOR UPDATE');
            $stmt->execute([$eventId]);
            $row = $stmt->fetch();

            if (!$row) {
                throw new DomainException('Sự kiện không tồn tại.', 404);
            }

            $cntStmt = $this->db->prepare('SELECT COUNT(*) FROM registrations WHERE event_id = ?');
            $cntStmt->execute([$eventId]);
            $row['registered'] = (int) $cntStmt->fetchColumn();

            $event = Event::fromRow($row);

            if ($event->hasStarted()) {
                throw new DomainException('Sự kiện đã diễn ra, không thể đăng ký.');
            }

            $dupStmt = $this->db->prepare('SELECT 1 FROM registrations WHERE event_id = ? AND user_id = ? LIMIT 1');
            $dupStmt->execute([$eventId, $userId]);
            if ($dupStmt->fetchColumn()) {
                throw new DomainException('Bạn đã đăng ký sự kiện này rồi.');
            }

            if ($event->isFull()) {
                throw new DomainException('Sự kiện đã hết chỗ.');
            }

            if (!$pricing->isAvailable($event)) {
                throw new DomainException('Loại vé "' . $pricing->label() . '" không áp dụng cho sự kiện này.');
            }

            $pricePaid = $pricing->price($event);

            $ins = $this->db->prepare(
                'INSERT INTO registrations (event_id, user_id, pricing, price_paid) VALUES (?, ?, ?, ?)'
            );
            $ins->execute([$eventId, $userId, $pricing->code(), $pricePaid]);

            $this->db->commit();

            return [
                'id'         => (int) $this->db->lastInsertId(),
                'pricing'    => $pricing,
                'price_paid' => $pricePaid,
            ];
        } catch (PDOException $ex) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            if (($ex->errorInfo[1] ?? null) === 1062) {
                throw new DomainException('Bạn đã đăng ký sự kiện này rồi.');
            }
            throw $ex;
        } catch (Throwable $ex) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $ex;
        }
    }

    public function findByEventAndUser(int $eventId, int $userId): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM registrations WHERE event_id = ? AND user_id = ? LIMIT 1');
        $stmt->execute([$eventId, $userId]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public function findWithEvent(int $registrationId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT r.*, e.title AS event_title, e.start_at
             FROM registrations r
             JOIN events e ON e.id = r.event_id
             WHERE r.id = ?
             LIMIT 1'
        );
        $stmt->execute([$registrationId]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public function listFor(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT r.id, r.event_id, r.pricing, r.price_paid, r.created_at,
                    e.title, e.location, e.start_at
             FROM registrations r
             JOIN events e ON e.id = r.event_id
             WHERE r.user_id = ?
             ORDER BY e.start_at DESC, r.id DESC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function attendees(int $eventId): array
    {
        $stmt = $this->db->prepare(
            'SELECT r.id, r.pricing, r.price_paid, r.created_at,
                    u.full_name, u.username, u.email
             FROM registrations r
             JOIN users u ON u.id = r.user_id
             WHERE r.event_id = ?
             ORDER BY r.created_at ASC, r.id ASC'
        );
        $stmt->execute([$eventId]);
        return $stmt->fetchAll();
    }
}
