<?php
class CategoryRepository {
    public function __construct(private PDO $pdo) {}

    public function all(): array {
        return $this->pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
    }

    public function find(int $id): ?array {
        $st = $this->pdo->prepare("SELECT * FROM categories WHERE id = ?");
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public function codeExists(string $code, ?int $excludeId = null): bool {
        $st = $this->pdo->prepare("SELECT COUNT(*) FROM categories WHERE code = ? AND id <> ?");
        $st->execute([$code, $excludeId ?? 0]);
        return $st->fetchColumn() > 0;
    }

    public function create(string $code, string $name, string $description): void {
        $st = $this->pdo->prepare("INSERT INTO categories (code, name, description) VALUES (?, ?, ?)");
        $st->execute([$code, $name, $description]);
    }

    public function update(int $id, string $code, string $name, string $description): void {
        $st = $this->pdo->prepare("UPDATE categories SET code = ?, name = ?, description = ? WHERE id = ?");
        $st->execute([$code, $name, $description, $id]);
    }

    // false if products still use it (foreign key)
    public function delete(int $id): bool {
        try {
            $this->pdo->prepare("DELETE FROM categories WHERE id = ?")->execute([$id]);
            return true;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') return false;
            throw $e;
        }
    }
}