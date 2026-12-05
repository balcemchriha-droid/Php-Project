<?php
class ProductRepository {
    public function __construct(private PDO $pdo) {}

    public function search(array $f = []): array {
        $sql = 'SELECT * FROM products WHERE 1=1';
        $params = [];
        if (!empty($f['q'])) {
            $sql .= ' AND (name LIKE ? OR reference LIKE ?)';
            $params[] = '%' . $f['q'] . '%';
            $params[] = '%' . $f['q'] . '%';
        }
        if (!empty($f['category'])) { $sql .= ' AND category_id = ?'; $params[] = (int) $f['category']; }
        if (isset($f['min']) && is_numeric($f['min'])) $sql .= ' AND price >= ' . (float) $f['min'];
        if (isset($f['max']) && is_numeric($f['max'])) $sql .= ' AND price <= ' . (float) $f['max'];
        if (!empty($f['promo'])) $sql .= ' AND promotion = 1';
        $stmt = $this->pdo->prepare($sql . ' ORDER BY name');
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find(int $id): ?array {
        $stmt = $this->pdo->prepare('SELECT p.*, c.name AS category FROM products p
            JOIN categories c ON c.id = p.category_id WHERE p.id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function categories(): array {
        return $this->pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll(PDO::FETCH_ASSOC);
    }
}