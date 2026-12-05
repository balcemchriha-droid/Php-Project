<?php
class AdminOrderRepository {
    public function __construct(private PDO $pdo) {}

    public function all(?string $status = null): array {
        $sql = "SELECT o.*, u.first_name, u.last_name, u.email
                FROM orders o
                JOIN users u ON u.id = o.user_id";
        $params = [];
        if ($status !== null && $status !== '') {
            $sql .= " WHERE o.status = ?";
            $params[] = $status;
        }
        $sql .= " ORDER BY o.created_at DESC";
        $st = $this->pdo->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    public function find(int $id): ?array {
        $st = $this->pdo->prepare(
            "SELECT o.*, u.first_name, u.last_name, u.email, u.phone, u.address
             FROM orders o
             JOIN users u ON u.id = o.user_id
             WHERE o.id = ?"
        );
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public function items(int $orderId): array {
        $st = $this->pdo->prepare(
            "SELECT i.*, p.name, p.reference
             FROM order_items i
             JOIN products p ON p.id = i.product_id
             WHERE i.order_id = ?"
        );
        $st->execute([$orderId]);
        return $st->fetchAll();
    }

    // Only a pending order can be validated. Returns false otherwise.
    public function validate(int $id, string $deliveryDate): bool {
        $st = $this->pdo->prepare(
            "UPDATE orders SET status = 'validated', delivery_date = ?
             WHERE id = ? AND status = 'pending'"
        );
        $st->execute([$deliveryDate, $id]);
        return $st->rowCount() > 0;
    }

    // Cancel a pending order and put the stock back, all or nothing
    public function cancel(int $id): bool {
        $this->pdo->beginTransaction();
        try {
            $st = $this->pdo->prepare(
                "UPDATE orders SET status = 'cancelled' WHERE id = ? AND status = 'pending'"
            );
            $st->execute([$id]);
            if ($st->rowCount() === 0) {
                $this->pdo->rollBack();
                return false;
            }
            $this->pdo->prepare(
                "UPDATE products p
                 JOIN order_items i ON i.product_id = p.id
                 SET p.quantity = p.quantity + i.quantity
                 WHERE i.order_id = ?"
            )->execute([$id]);
            $this->pdo->commit();
            return true;
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }
}