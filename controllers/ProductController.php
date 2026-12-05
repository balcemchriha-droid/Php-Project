<?php
require_once __DIR__ . '/../model/ProductRepository.php';

class ProductController {
    private ProductRepository $products;
    public function __construct(PDO $pdo) { $this->products = new ProductRepository($pdo); }

    public function index(): void {
        render('catalog', ['products' => $this->products->search(), 'categories' => $this->products->categories()]);
    }

    public function show(): void {
        $product = $this->products->find((int) ($_GET['id'] ?? 0));
        if (!$product) { http_response_code(404); exit('Produit introuvable'); }
        render('product', ['product' => $product]);
    }
}