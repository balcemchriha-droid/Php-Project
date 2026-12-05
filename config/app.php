<?php
session_start();
require __DIR__ . '/database.php';

// Protège l'affichage contre les failles XSS
function e($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $page): void {
    header("Location: index.php?page=$page");
    exit;
}

function isLogged(): bool {
    return isset($_SESSION['user_id']);
}

// Jeton CSRF : vérifie que le formulaire vient de notre site
function csrfToken(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function checkCsrf(): void {
    if (!hash_equals(csrfToken(), (string) ($_POST['csrf'] ?? ''))) {
        http_response_code(403);
        exit('Requête refusée');
    }
}

// Affiche en-tête + page + pied de page
function render(string $view, array $data = []): void {
    extract($data);
    require __DIR__ . '/../views/layout/header.php';
    require __DIR__ . "/../views/front/$view.php";
    require __DIR__ . '/../views/layout/footer.php';
}