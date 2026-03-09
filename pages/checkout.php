<h1>Konfirmasi Checkout</h1>
<p>Total yang harus dibayar: Rp <?= number_format($total) ?></p>
<form action="/ecommerce-sentiment/index.php?action=checkout" method="post">
    <button type="submit">Konfirmasi Pesanan</button>
</form>