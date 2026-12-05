<?php
require_once __DIR__ . '/../model/CategoryRepository.php';

class AdminCategoryController {
    private CategoryRepository $repo;

    public function __construct(PDO $pdo) {
        requireAdmin();
        $this->repo = new CategoryRepository($pdo);
    }

    public function index(): void {
        renderAdmin('categories', [
            'categories' => $this->repo->all(),
            'flash'      => flash(),
        ]);
    }

    public function form(): void {
        $id = (int) ($_GET['id'] ?? 0);
        renderAdmin('category_form', [
            'category' => $id ? $this->repo->find($id) : null,
            'error'    => flash(),
        ]);
    }

    public function save(): void {
        checkCsrf();
        $id   = (int) ($_POST['id'] ?? 0);
        $code = trim($_POST['code'] ?? '');
        $name = trim($_POST['name'] ?? '');
        $desc = trim($_POST['description'] ?? '');
        $back = 'admin-category-form' . ($id ? "&id=$id" : '');

        if ($code === '' || $name === '') {
            flash('Le code et le nom sont obligatoires.');
            redirect($back);
        }
        if ($this->repo->codeExists($code, $id ?: null)) {
            flash('Ce code existe déjà.');
            redirect($back);
        }

        $id ? $this->repo->update($id, $code, $name, $desc)
            : $this->repo->create($code, $name, $desc);

        flash('Catégorie enregistrée.');
        redirect('admin-categories');
    }

    public function delete(): void {
        checkCsrf();
        $ok = $this->repo->delete((int) ($_POST['id'] ?? 0));
        flash($ok ? 'Catégorie supprimée.'
                  : 'Suppression impossible : des produits utilisent cette catégorie.');
        redirect('admin-categories');
    }
}