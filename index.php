<?php
require __DIR__ . '/config/app.php';
require __DIR__ . '/controllers/UserController.php';
require __DIR__ . '/controllers/ProductController.php';
require __DIR__ . '/controllers/OrderController.php';

switch ($_GET['page'] ?? 'home') {
    case 'home':        (new ProductController($pdo))->index(); break;
    case 'product':     (new ProductController($pdo))->show(); break;
    case 'register':    (new UserController($pdo))->register(); break;
    case 'login':       (new UserController($pdo))->login(); break;
    case 'logout':      (new UserController($pdo))->logout(); break;
    case 'cart':        (new OrderController($pdo))->index(); break;
    case 'cart-add':    (new OrderController($pdo))->add(); break;
    case 'cart-update': (new OrderController($pdo))->update(); break;
    case 'cart-remove': (new OrderController($pdo))->remove(); break;
    case 'checkout':    (new OrderController($pdo))->checkout(); break;
    default: http_response_code(404); echo 'Page introuvable';
}