<?php
class UserRepository {
    public function __construct(private PDO $pdo) {}

    public function findByEmail(string $email): ?array {
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function create(array $d): int {
        $stmt = $this->pdo->prepare(
            'INSERT INTO users (first_name, last_name, email, password, phone, address)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $d['first_name'], $d['last_name'], $d['email'],
            password_hash($d['password'], PASSWORD_DEFAULT),
            $d['phone'], $d['address'],
        ]);
        return (int) $this->pdo->lastInsertId();
    }
}