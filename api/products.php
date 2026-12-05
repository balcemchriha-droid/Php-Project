<?php
require __DIR__ . '/../config/database.php';
require __DIR__ . '/../model/ProductRepository.php';
header('Content-Type: application/json; charset=utf-8');
echo json_encode((new ProductRepository($pdo))->search(array_filter($_GET, 'is_string')));