<?php
require_once __DIR__ . '/../model/UserRepository.php';

class UserController {
    private UserRepository $users;

    public function __construct(PDO $pdo) {
        $this->users = new UserRepository($pdo);
    }

    public function register(): void {
        $errors = [];
        $old = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            checkCsrf();
            foreach (['first_name', 'last_name', 'email', 'phone', 'address'] as $field) {
                $old[$field] = trim($_POST[$field] ?? '');
                if ($old[$field] === '') $errors[] = 'Tous les champs sont obligatoires.';
            }
            $password = $_POST['password'] ?? '';
            if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Email invalide.';
            if (!preg_match('/^(?=.*[a-zA-Z])(?=.*[0-9]).{8,}$/', $password)) {
                $errors[] = 'Mot de passe : 8 caractères minimum, avec lettres et chiffres.';
            }
            if (!$errors && $this->users->findByEmail($old['email'])) $errors[] = 'Cet email est déjà utilisé.';

            if (!$errors) {
                $id = $this->users->create($old + ['password' => $password]);
                $this->openSession($id, 'customer', $old['first_name']);
                redirect('home');
            }
        }
        render('register', ['errors' => array_unique($errors), 'old' => $old]);
    }

    public function login(): void {
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            checkCsrf();
            $user = $this->users->findByEmail(trim($_POST['email'] ?? ''));
            if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
                $this->openSession((int) $user['id'], $user['role'], $user['first_name']);
                redirect('home');
            }
            $errors[] = 'Email ou mot de passe incorrect.';
        }
        render('login', ['errors' => $errors]);
    }

    public function logout(): void {
        $_SESSION = [];
        session_destroy();
        redirect('home');
    }

    private function openSession(int $id, string $role, string $name): void {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $id;
        $_SESSION['role'] = $role;
        $_SESSION['name'] = $name;
    }
}