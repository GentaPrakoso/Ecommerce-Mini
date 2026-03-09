<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: /ecommerce-sentiment/index.php?action=login");
    exit;
}
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../models/Review.php';

$productModel = new Product();
$orderModel = new Order();
$reviewModel = new Review();

$totalProducts = $productModel->getTotal();
$totalOrders = $orderModel->countOrders();
$totalSales = $orderModel->getTotalSales();
$sentimentCounts = $reviewModel->getSentimentCounts();

include __DIR__ . '/../partials/header.php';
?>
<h1>Dashboard Admin</h1>
<div class="stats">
    <p>Total Produk: <?= $totalProducts ?></p>
    <p>Total Pesanan: <?= $totalOrders ?></p>
    <p>Total Penjualan (selesai): Rp <?= number_format($totalSales) ?></p>
</div>

<h2>Statistik Sentimen Ulasan</h2>
<ul>
    <li>Positif: <?= $sentimentCounts['positif'] ?? 0 ?></li>
    <li>Negatif: <?= $sentimentCounts['negatif'] ?? 0 ?></li>
    <li>Netral: <?= $sentimentCounts['netral'] ?? 0 ?></li>
</ul>

<a href="/ecommerce-sentiment/admin/products.php">Kelola Produk</a> |
<a href="/ecommerce-sentiment/admin/orders.php">Lihat Pesanan</a> |
<a href="/ecommerce-sentiment/admin/sentiment.php">Detail Sentimen</a>

<?php include __DIR__ . '/../partials/footer.php'; ?>