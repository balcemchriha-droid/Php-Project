<?php
class AdminProductRepository {
    public function __construct(private PDO $pdo) {}

    public function allWithCategory(): array {
        return $this->pdo->query(
            "SELECT p.*, c.name AS category_name
             FROM products p
             JOIN categories c ON c.id = p.category_id
             ORDER BY p.name"
        )->fetchAll();
    }

    public function find(int $id): ?array {
        $st = $this->pdo->prepare("SELECT * FROM products WHERE id = ?");
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public function referenceExists(string $ref, int $excludeId = 0): bool {
        $st = $this->pdo->prepare("SELECT COUNT(*) FROM products WHERE reference = ? AND id <> ?");
        $st->execute([$ref, $excludeId]);
        return $st->fetchColumn() > 0;
    }

    public function create(array $d): void {
        $st = $this->pdo->prepare(
            "INSERT INTO products (reference, name, price, quantity, image, available, promotion, category_id)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $st->execute([$d['reference'], $d['name'], $d['price'], $d['quantity'],
                      $d['image'], $d['available'], $d['promotion'], $d['category_id']]);
    }

    public function update(int $id, array $d): void {
        $st = $this->pdo->prepare(
            "UPDATE products SET reference = ?, name = ?, price = ?, quantity = ?, image = ?,
                    available = ?, promotion = ?, category_id = ?
             WHERE id = ?"
        );
        $st->execute([$d['reference'], $d['name'], $d['price'], $d['quantity'], $d['image'],
                      $d['available'], $d['promotion'], $d['category_id'], $id]);
    }

    public function delete(int $id): string {
        try {
            $this->pdo->prepare("DELETE FROM products WHERE id = ?")->execute([$id]);
            return 'deleted';
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $this->pdo->prepare("UPDATE products SET available = 0 WHERE id = ?")->execute([$id]);
                return 'archived';
            }
            throw $e;
        }
    }
}