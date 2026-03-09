<h1>Keranjang Belanja</h1>
<?php if (empty($items)): ?>
    <p>Keranjang kosong.</p>
<?php else: ?>
    <form action="/ecommerce-sentiment/index.php?action=cart_update" method="post">
        <table>
            <tr>
                <th>Produk</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
                <th>Aksi</th>
            </tr>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= $item['nama_produk'] ?></td>
                    <td>Rp <?= number_format($item['harga']) ?></td>
                    <td><input type="number" name="qty[<?= $item['id'] ?>]" value="<?= $item['qty'] ?>" min="0" max="<?= $item['stok'] ?>"></td>
                    <td>Rp <?= number_format($item['harga'] * $item['qty']) ?></td>
                    <td><a href="/ecommerce-sentiment/index.php?action=cart_remove&id=<?= $item['id'] ?>">Hapus</a></td>
                </tr>
            <?php endforeach; ?>
        </table>
        <p><strong>Total: Rp <?= number_format($total) ?></strong></p>
        <button type="submit">Update Keranjang</button>
        <a href="/ecommerce-sentiment/index.php?action=checkout">Checkout</a>
    </form>
<?php endif; ?>