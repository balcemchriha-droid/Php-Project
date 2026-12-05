<?php
require_once __DIR__ . '/Categorie.php';

class CategorieModel {
    public function __construct(private PDO $pdo) {}

    public function all(): array {
        return $this->pdo->query("SELECT * FROM categories ORDER BY nom")->fetchAll();
    }

    public function find(int $id): ?array {
        $st = $this->pdo->prepare("SELECT * FROM categories WHERE id = ?");
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public function create(Categorie $c): int {
        $st = $this->pdo->prepare(
            "INSERT INTO categories (code, nom, description) VALUES (?, ?, ?)"
        );
        $st->execute([$c->getCode(), $c->getNomCategorie(), $c->getDescription()]);
        return (int) $this->pdo->lastInsertId();
    }

    public function update(Categorie $c): bool {
        $st = $this->pdo->prepare(
            "UPDATE categories SET code = ?, nom = ?, description = ? WHERE id = ?"
        );
        return $st->execute([
            $c->getCode(),
            $c->getNomCategorie(),
            $c->getDescription(),
            $c->getId()
        ]);
    }

    public function deleteCategorie(int $id): bool {
        try {
            $st = $this->pdo->prepare("DELETE FROM categories WHERE id = ?");
            return $st->execute([$id]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                return false;
            }
            throw $e;
        }
    }

    public function codeExists(string $code, ?int $excludeId = null): bool {
        $sql = "SELECT COUNT(*) FROM categories WHERE code = ?";
        $params = [$code];
        if ($excludeId !== null) {
            $sql .= " AND id <> ?";
            $params[] = $excludeId;
        }
        $st = $this->pdo->prepare($sql);
        $st->execute($params);
        return $st->fetchColumn() > 0;
    }
}