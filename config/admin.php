<?php
// Call at the top of EVERY admin action
function requireAdmin(): void {
    if (!isLogged() || ($_SESSION['role'] ?? '') !== 'admin') {
        redirect('login');
    }
}

function renderAdmin(string $view, array $data = []): void {
    extract($data);
    require __DIR__ . '/../views/layout/header.php';
    require __DIR__ . "/../views/admin/$view.php";
    require __DIR__ . '/../views/layout/footer.php';
}

function flash(?string $msg = null): ?string {
    if ($msg !== null) { $_SESSION['flash'] = $msg; return null; }
    $m = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $m;
}