
<?php include 'partials/header.php'; ?>
<?php
require_once __DIR__ . '/../models/Review.php';
$product = $data;
$reviewModel = new Review();
$reviews = $reviewModel->readByProduct($product['id'])->fetchAll(PDO::FETCH_ASSOC);
?>
<h1><?= $product['nama_produk'] ?></h1>
<img src="/ecommerce-sentiment/assets/images/<?= $product['gambar'] ?>" width="300">
<p><?= $product['deskripsi'] ?></p>
<p>Harga: Rp <?= number_format($product['harga']) ?></p>
<p>Stok: <?= $product['stok'] ?></p>
<p>Kategori: <?= $product['nama_kategori'] ?></p>

<?php if (isset($_SESSION['user_id'])): ?>
    <form action="/ecommerce-sentiment/index.php?action=cart_add" method="post">
        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
        <label>Jumlah: <input type="number" name="qty" value="1" min="1" max="<?= $product['stok'] ?>"></label>
        <button type="submit">Tambah ke Keranjang</button>
    </form>
<?php endif; ?>

<h2>Ulasan</h2>
<?php if (isset($_SESSION['user_id'])): ?>
    <form action="/ecommerce-sentiment/index.php?action=review_create" method="post">
        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
        <textarea name="komentar" placeholder="Tulis ulasan..." required></textarea><br>
        <label>Rating: 
            <select name="rating">
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5</option>
            </select>
        </label><br>
        <button type="submit">Kirim Ulasan</button>
    </form>
<?php endif; ?>

<div class="reviews">
    <?php foreach ($reviews as $review): ?>
        <div class="review">
            <strong><?= $review['username'] ?></strong> (Rating: <?= $review['rating'] ?>) 
            <span class="sentiment <?= $review['sentiment_label'] ?>">[<?= $review['sentiment_label'] ?>]</span>
            <p><?= $review['komentar'] ?></p>
            <small><?= $review['created_at'] ?></small>
        </div>
    <?php endforeach; ?>
</div>

<?php include 'partials/footer.php'; ?>