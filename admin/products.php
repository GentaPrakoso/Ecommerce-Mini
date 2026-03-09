<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: /ecommerce-sentiment/index.php?action=login");
    exit;
}
require_once __DIR__ . '/../models/Product.php';
$productModel = new Product();
$products = $productModel->read()->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/../partials/header.php';
?>
<h1>Manajemen Produk</h1>
<a href="/ecommerce-sentiment/index.php?action=product_create">Tambah Produk</a>
<table border="1">
    <tr>
        <th>ID</th>
        <th>Gambar</th>
        <th>Nama</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Kategori</th>
        <th>Aksi</th>
    </tr>
    <?php foreach ($products as $p): ?>
    <tr>
        <td><?= $p['id'] ?></td>
        <td><img src="/ecommerce-sentiment/assets/images/<?= $p['gambar'] ?>" width="50"></td>
        <td><?= $p['nama_produk'] ?></td>
        <td><?= $p['harga'] ?></td>
        <td><?= $p['stok'] ?></td>
        <td><?= $p['nama_kategori'] ?></td>
        <td>
            <a href="/ecommerce-sentiment/index.php?action=product_edit&id=<?= $p['id'] ?>">Edit</a>
            <a href="/ecommerce-sentiment/index.php?action=product_delete&id=<?= $p['id'] ?>" onclick="return confirm('Yakin?')">Hapus</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php include __DIR__ . '/../partials/footer.php'; ?>