<?php
require_once __DIR__ . '/../model/AdminProductRepository.php';
require_once __DIR__ . '/../model/CategoryRepository.php';

class AdminProductController {
    private AdminProductRepository $repo;
    private CategoryRepository $categories;

    public function __construct(PDO $pdo) {
        requireAdmin();
        $this->repo = new AdminProductRepository($pdo);
        $this->categories = new CategoryRepository($pdo);
    }

    public function index(): void {
        renderAdmin('products', ['products' => $this->repo->allWithCategory(), 'flash' => flash()]);
    }

    public function form(): void {
        $id = (int) ($_GET['id'] ?? 0);
        renderAdmin('product_form', [
            'product'    => $id ? $this->repo->find($id) : null,
            'categories' => $this->categories->all(),
            'error'      => flash(),
        ]);
    }

    public function save(): void {
        checkCsrf();
        $id  = (int) ($_POST['id'] ?? 0);
        $old = $id ? $this->repo->find($id) : null;
        $back = 'admin-product-form' . ($id ? "&id=$id" : '');

        $d = [
            'reference'   => trim($_POST['reference'] ?? ''),
            'name'        => trim($_POST['name'] ?? ''),
            'price'       => $_POST['price'] ?? '',
            'quantity'    => $_POST['quantity'] ?? '',
            'available'   => isset($_POST['available']) ? 1 : 0,
            'promotion'   => isset($_POST['promotion']) ? 1 : 0,
            'category_id' => (int) ($_POST['category_id'] ?? 0),
            'image'       => $old['image'] ?? '',
        ];

        // Validation
        if ($d['reference'] === '' || $d['name'] === '' || $d['category_id'] === 0) {
            flash('Reference, name and category are required.'); redirect($back);
        }
        if (!is_numeric($d['price']) || $d['price'] < 0 ||
            filter_var($d['quantity'], FILTER_VALIDATE_INT) === false || $d['quantity'] < 0) {
            flash('Price and quantity must be valid positive numbers.'); redirect($back);
        }
        if ($this->repo->referenceExists($d['reference'], $id)) {
            flash('This reference already exists.'); redirect($back);
        }

        // Photo upload (optional)
        if (!empty($_FILES['image']['name'])) {
            $file = $this->uploadImage($_FILES['image']);
            if ($file === null) {
                flash('Invalid image (JPG, PNG or WEBP, max 2 MB).'); redirect($back);
            }
            if ($old && $old['image'] !== '') {
                @unlink(__DIR__ . '/../public/uploads/' . basename($old['image']));
            }
            $d['image'] = $file;
        }

        $id ? $this->repo->update($id, $d) : $this->repo->create($d);
        flash('Product saved.');
        redirect('admin-products');
    }

    public function delete(): void {
        checkCsrf();
        $result = $this->repo->delete((int) ($_POST['id'] ?? 0));
        flash($result === 'deleted'
            ? 'Product deleted.'
            : 'Product already ordered: it was hidden (unavailable) instead of deleted.');
        redirect('admin-products');
    }

    // Returns the new file name, or null if the file is not acceptable
    private function uploadImage(array $f): ?string {
        if ($f['error'] !== UPLOAD_ERR_OK || $f['size'] > 2 * 1024 * 1024) return null;

        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        if (!isset($allowed[$mime])) return null;

        $dir = __DIR__ . '/../public/uploads/';
        if (!is_dir($dir)) mkdir($dir, 0755, true);

        $name = bin2hex(random_bytes(8)) . '.' . $allowed[$mime];
        return move_uploaded_file($f['tmp_name'], $dir . $name) ? $name : null;
    }
}