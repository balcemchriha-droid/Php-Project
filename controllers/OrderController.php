<?php
require_once __DIR__ . '/../model/ProductRepository.php';
require_once __DIR__ . '/../model/OrderRepository.php';

class OrderController {
    private ProductRepository $products;
    private OrderRepository $orders;
    public function __construct(PDO $pdo) {
        $this->products = new ProductRepository($pdo);
        $this->orders = new OrderRepository($pdo);
    }

    private function lines(): array {
        $lines = [];
        foreach ($_SESSION['cart'] ?? [] as $id => $qty) {
            $p = $this->products->find((int) $id);
            if (!$p) { unset($_SESSION['cart'][$id]); continue; }
            $lines[] = ['id' => (int) $id, 'name' => $p['name'], 'price' => (float) $p['price'], 'qty' => $qty, 'amount' => $qty * $p['price']];
        }
        return $lines;
    }

    private function view(string $message = '', string $error = ''): void {
        $lines = $this->lines();
        render('cart', ['lines' => $lines, 'total' => array_sum(array_column($lines, 'amount')), 'message' => $message, 'error' => $error]);
    }

    public function index(): void {
        $message = $_SESSION['flash'] ?? '';
        unset($_SESSION['flash']);
        $this->view($message);
    }

    private function setQuantity(int $id, int $qty): void {
        $p = $this->products->find($id);
        if (!$p || !$p['available']) return;
        $qty = min($qty, (int) $p['quantity']);
        if ($qty > 0) $_SESSION['cart'][$id] = $qty;
        else unset($_SESSION['cart'][$id]);
    }

    private function requirePost(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('cart');
        checkCsrf();
    }

    public function add(): void {
        $this->requirePost();
        $id = (int) ($_POST['id'] ?? 0);
        $this->setQuantity($id, ($_SESSION['cart'][$id] ?? 0) + max(1, (int) ($_POST['qty'] ?? 1)));
        redirect('cart');
    }

    public function update(): void {
        $this->requirePost();
        $this->setQuantity((int) ($_POST['id'] ?? 0), (int) ($_POST['qty'] ?? 0));
        redirect('cart');
    }

    public function remove(): void {
        $this->requirePost();
        unset($_SESSION['cart'][(int) ($_POST['id'] ?? 0)]);
        redirect('cart');
    }

    public function checkout(): void {
        $this->requirePost();
        if (!isLogged()) redirect('login');
        $lines = $this->lines();
        if (!$lines) redirect('cart');
        try {
            $id = $this->orders->create($_SESSION['user_id'], $lines, array_sum(array_column($lines, 'amount')));
        } catch (RuntimeException $ex) {
            $this->view('', $ex instanceof PDOException ? 'Erreur lors de la commande.' : $ex->getMessage());
            return;
        }
        unset($_SESSION['cart']);
        $_SESSION['flash'] = "Commande n° $id enregistrée, en attente de validation.";
        redirect('cart');
    }
}