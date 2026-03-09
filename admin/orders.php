<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: /ecommerce-sentiment/index.php?action=login");
    exit;
}
require_once __DIR__ . '/../models/Order.php';
$orderModel = new Order();
$orders = $orderModel->readAll()->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/../partials/header.php';
?>
<h1>Daftar Pesanan</h1>
<table border="1">
    <tr>
        <th>ID</th>
        <th>User</th>
        <th>Total</th>
        <th>Status</th>
        <th>Tanggal</th>
    </tr>
    <?php foreach ($orders as $o): ?>
    <tr>
        <td><?= $o['id'] ?></td>
        <td><?= $o['username'] ?></td>
        <td><?= $o['total_harga'] ?></td>
        <td><?= $o['status'] ?></td>
        <td><?= $o['created_at'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>
<?php include __DIR__ . '/../partials/footer.php'; ?>