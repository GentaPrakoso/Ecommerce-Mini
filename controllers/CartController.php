<?php include 'partials/header.php'; ?>
<?php

class CartController {
    public function add() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: /ecommerce-sentiment/index.php?action=login");
            return;
        }
        $product_id = $_POST['product_id'];
        $qty = $_POST['qty'] ?? 1;

        // Inisialisasi keranjang di session
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        // Jika sudah ada, tambah qty
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id] += $qty;
        } else {
            $_SESSION['cart'][$product_id] = $qty;
        }

        header("Location: /ecommerce-sentiment/index.php?action=cart");
    }

    public function update() {
        foreach ($_POST['qty'] as $product_id => $qty) {
            if ($qty <= 0) {
                unset($_SESSION['cart'][$product_id]);
            } else {
                $_SESSION['cart'][$product_id] = $qty;
            }
        }
        header("Location: /ecommerce-sentiment/index.php?action=cart");
    }

    public function remove($product_id) {
        unset($_SESSION['cart'][$product_id]);
        header("Location: /ecommerce-sentiment/index.php?action=cart");
    }

    public function view() {
        // Ambil data produk dari database berdasarkan id di session cart
        require_once __DIR__ . '/../models/Product.php';
        $productModel = new Product();
        $items = [];
        $total = 0;
        if (!empty($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $id => $qty) {
                $productModel->id = $id;
                $product = $productModel->readOne();
                if ($product) {
                    $product['qty'] = $qty;
                    $items[] = $product;
                    $total += $product['harga'] * $qty;
                }
            }
        }
        include __DIR__ . '/../pages/cart.php';
    }
}
?>
