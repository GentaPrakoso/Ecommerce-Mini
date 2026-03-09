<?php
$action = $_GET['action'] ?? 'shop';

// Public routes
switch ($action) {
    case 'register':
        require_once 'controllers/AuthController.php';
        $auth = new AuthController();
        $auth->register();
        break;
    case 'login':
        require_once 'controllers/AuthController.php';
        $auth = new AuthController();
        $auth->login();
        break;
    case 'logout':
        require_once 'controllers/AuthController.php';
        $auth = new AuthController();
        $auth->logout();
        break;
    case 'shop':
        require_once 'controllers/ProductController.php';
        $pc = new ProductController();
        $pc->index();
        break;
    case 'product_detail':
        require_once 'controllers/ProductController.php';
        $pc = new ProductController();
        $pc->detail($_GET['id']);
        break;
    case 'cart':
        require_once 'controllers/CartController.php';
        $cc = new CartController();
        $cc->view();
        break;
    case 'cart_add':
        require_once 'controllers/CartController.php';
        $cc = new CartController();
        $cc->add();
        break;
    case 'cart_update':
        require_once 'controllers/CartController.php';
        $cc = new CartController();
        $cc->update();
        break;
    case 'cart_remove':
        require_once 'controllers/CartController.php';
        $cc = new CartController();
        $cc->remove($_GET['id']);
        break;
    case 'checkout':
        require_once 'controllers/OrderController.php';
        $oc = new OrderController();
        $oc->checkout();
        break;
    case 'review_create':
        require_once 'controllers/ReviewController.php';
        $rc = new ReviewController();
        $rc->create();
        break;
    case 'product_create':
        require_once 'controllers/ProductController.php';
        $pc = new ProductController();
        $pc->create();
        break;
    case 'product_edit':
        require_once 'controllers/ProductController.php';
        $pc = new ProductController();
        $pc->edit($_GET['id']);
        break;
    case 'product_delete':
        require_once 'controllers/ProductController.php';
        $pc = new ProductController();
        $pc->delete($_GET['id']);
        break;
    default:
        echo "Halaman tidak ditemukan.";
        break;
}
?>