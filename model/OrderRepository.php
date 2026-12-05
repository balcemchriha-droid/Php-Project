<?php
class OrderRepository {
    public function __construct(private PDO $pdo) {}

    public function create(int $userId, array $lines, float $total): int {
        $this->pdo->beginTransaction();
        try {
            $this->pdo->prepare('INSERT INTO orders (user_id, total) VALUES (?, ?)')->execute([$userId, $total]);
            $orderId = (int) $this->pdo->lastInsertId();
            $item = $this->pdo->prepare('INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES (?, ?, ?, ?)');
            $stock = $this->pdo->prepare('UPDATE products SET quantity = quantity - ? WHERE id = ? AND quantity >= ? AND available = 1');
            foreach ($lines as $l) {
                $stock->execute([$l['qty'], $l['id'], $l['qty']]);
                if ($stock->rowCount() === 0) throw new RuntimeException('Stock insuffisant pour ' . $l['name']);
                $item->execute([$orderId, $l['id'], $l['qty'], $l['price']]);
            }
            $this->pdo->commit();
            return $orderId;
        } catch (Throwable $ex) {
            $this->pdo->rollBack();
            throw $ex;
        }
    }
}