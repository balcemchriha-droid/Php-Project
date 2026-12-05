<?php
require_once __DIR__ . '/../model/AdminOrderRepository.php';

class AdminOrderController {
    private AdminOrderRepository $repo;

    public function __construct(PDO $pdo) {
        requireAdmin();
        $this->repo = new AdminOrderRepository($pdo);
    }

    public function index(): void {
        $status = $_GET['status'] ?? '';
        if (!in_array($status, ['', 'pending', 'validated', 'cancelled'], true)) $status = '';
        renderAdmin('orders', [
            'orders' => $this->repo->all($status),
            'status' => $status,
            'flash'  => flash(),
        ]);
    }

    public function show(): void {
        $id = (int) ($_GET['id'] ?? 0);
        $order = $this->repo->find($id);
        if (!$order) { flash('Order not found.'); redirect('admin-orders'); }
        renderAdmin('order_detail', [
            'order' => $order,
            'items' => $this->repo->items($id),
            'flash' => flash(),
        ]);
    }

    public function cancel(): void {
        checkCsrf();
        $id = (int) ($_POST['id'] ?? 0);
        flash($this->repo->cancel($id)
            ? 'Order cancelled and stock restored.'
            : 'Only pending orders can be cancelled.');
        redirect("admin-order&id=$id");
    }
}