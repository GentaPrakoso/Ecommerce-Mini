<?php
// $products dari controller
include 'partials/header.php';
?>
<h1>Daftar Produk</h1>
<div class="products">
    <?php if (empty($products)): ?>
        <p>Belum ada produk.</p>
    <?php else: ?>
        <?php foreach ($products as $product): ?>
            <div class="product-card">
                <img src="/ecommerce-sentiment/assets/images/<?= $product['gambar'] ?>" alt="<?= $product['nama_produk'] ?>" width="150">
                <h3><?= $product['nama_produk'] ?></h3>
                <p>Rp <?= number_format($product['harga']) ?></p>
                <p>Stok: <?= $product['stok'] ?></p>
                <a href="/ecommerce-sentiment/index.php?action=product_detail&id=<?= $product['id'] ?>">Lihat Detail</a>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<?php include 'partials/footer.php'; ?>