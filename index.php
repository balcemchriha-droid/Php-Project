<?php
require __DIR__ . '/config/app.php';
require __DIR__ . '/controllers/UserController.php';
require __DIR__ . '/controllers/ProductController.php';
require __DIR__ . '/controllers/OrderController.php';
require __DIR__ . '/controllers/AdminProductController.php';
require __DIR__ . '/controllers/AdminOrderController.php';
require __DIR__ . '/config/admin.php';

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
    case 'admin-products':      (new AdminProductController($pdo))->index();  break;
    case 'admin-product-form':    (new AdminProductController($pdo))->form();   break;
    case 'admin-product-save':    (new AdminProductController($pdo))->save();   break;
    case 'admin-product-delete':  (new AdminProductController($pdo))->delete(); break;
    case 'admin-orders':        (new AdminOrderController($pdo))->index();  break;
    case 'admin-order':         (new AdminOrderController($pdo))->show();   break;
    case 'admin-order-cancel':  (new AdminOrderController($pdo))->cancel(); break;
    case 'admin-order-validate': (new AdminOrderController($pdo))->validate(); break;
    case 'admin-categories':      (new AdminCategoryController($pdo))->index();  break;
    case 'admin-category-form':   (new AdminCategoryController($pdo))->form();   break;
    case 'admin-category-save':   (new AdminCategoryController($pdo))->save();   break;
    case 'admin-category-delete': (new AdminCategoryController($pdo))->delete(); break;
    
    default: http_response_code(404); echo 'Page introuvable';
}