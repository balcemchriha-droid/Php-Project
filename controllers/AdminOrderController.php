<?php
require_once __DIR__ . '/../model/AdminOrderRepository.php';
require_once __DIR__ . '/../config/mail.php';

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

    public function validate(): void {
        checkCsrf();
        $id   = (int) ($_POST['id'] ?? 0);
        $date = $_POST['delivery_date'] ?? '';
        $back = "admin-order&id=$id";

        // The date must be a real Y-m-d date and not in the past
        $d = DateTime::createFromFormat('Y-m-d', $date);
        if (!$d || $d->format('Y-m-d') !== $date || $date < date('Y-m-d')) {
            flash('Invalid delivery date.');
            redirect($back);
        }

        if (!$this->repo->validate($id, $date)) {
            flash('Only pending orders can be validated.');
            redirect($back);
        }

        // Order is validated in the database: now tell the customer
        try {
            $sent = sendOrderValidatedMail($this->repo->find($id), $this->repo->items($id), $date);
        } catch (Throwable $e) {   // e.g. mail.local.php missing
            error_log('Mail error: ' . $e->getMessage());
            $sent = false;
        }
        flash($sent ? 'Order validated and e-mail sent.'
                    : 'Order validated, but the e-mail could not be sent.');
        redirect($back);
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