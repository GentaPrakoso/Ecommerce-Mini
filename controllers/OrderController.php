
<?php include 'partials/header.php'; ?>
<?php
require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../models/Product.php';

class OrderController {
    public function checkout() {
        if (!isset($_SESSION['user_id']) || empty($_SESSION['cart'])) {
            header("Location: /ecommerce-sentiment/index.php?action=cart");
            return;
        }

        $user_id = $_SESSION['user_id'];
        $cart = $_SESSION['cart'];

        // Hitung total
        $productModel = new Product();
        $total = 0;
        $items = [];
        foreach ($cart as $product_id => $qty) {
            $productModel->id = $product_id;
            $product = $productModel->readOne();
            if ($product && $product['stok'] >= $qty) {
                $items[] = [
                    'product_id' => $product_id,
                    'qty' => $qty,
                    'harga' => $product['harga'],
                    'nama' => $product['nama_produk']
                ];
                $total += $product['harga'] * $qty;
            } else {
                // Stok tidak cukup, redirect dengan pesan error
                $_SESSION['error'] = "Stok produk {$product['nama_produk']} tidak mencukupi.";
                header("Location: /ecommerce-sentiment/index.php?action=cart");
                return;
            }
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Proses checkout
            $order = new Order();
            $order->user_id = $user_id;
            $order->total_harga = $total;
            $order->status = 'pending';
            $order_id = $order->create();

            if ($order_id) {
                foreach ($items as $item) {
                    $order->addItem($order_id, $item['product_id'], $item['qty'], $item['harga']);
                    // Kurangi stok
                    $productModel->id = $item['product_id'];
                    $product = $productModel->readOne();
                    $newStok = $product['stok'] - $item['qty'];
                    $productModel->stok = $newStok;
                    $productModel->update(); // asumsi method update sudah ada
                }
                // Kosongkan keranjang
                unset($_SESSION['cart']);
                header("Location: /ecommerce-sentiment/index.php?action=order_success");
            } else {
                echo "Gagal memproses pesanan.";
            }
        } else {
            // Tampilkan halaman konfirmasi checkout
            include __DIR__ . '/../pages/checkout.php';
        }
    }
}
?>