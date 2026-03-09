<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: /ecommerce-sentiment/index.php?action=login");
    exit;
}
require_once __DIR__ . '/../models/Review.php';
$reviewModel = new Review();
$reviews = $reviewModel->readAll()->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/../partials/header.php';
?>
<h1>Ulasan dan Analisis Sentimen</h1>
<table border="1">
    <tr>
        <th>User</th>
        <th>Produk</th>
        <th>Komentar</th>
        <th>Rating</th>
        <th>Sentimen</th>
        <th>Tanggal</th>
    </tr>
    <?php foreach ($reviews as $r): ?>
    <tr>
        <td><?= $r['username'] ?></td>
        <td><?= $r['nama_produk'] ?></td>
        <td><?= $r['komentar'] ?></td>
        <td><?= $r['rating'] ?></td>
        <td><?= $r['sentiment_label'] ?></td>
        <td><?= $r['created_at'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>
<?php include __DIR__ . '/../partials/footer.php'; ?>