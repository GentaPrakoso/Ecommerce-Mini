<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Commerce Sentimen</title>
    <link rel="stylesheet" href="/ecommerce-sentiment/assets/css/style.css">
</head>
<body>
    <header>
        <nav>
            <a href="/ecommerce-sentiment/index.php?action=shop">Shop</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="/ecommerce-sentiment/index.php?action=cart">Cart</a>
                <a href="/ecommerce-sentiment/index.php?action=logout">Logout (<?= $_SESSION['username'] ?>)</a>
                <?php if ($_SESSION['role'] == 'admin'): ?>
                    <a href="/ecommerce-sentiment/admin/dashboard.php">Admin</a>
                <?php endif; ?>
            <?php else: ?>
                <a href="/ecommerce-sentiment/index.php?action=login">Login</a>
                <a href="/ecommerce-sentiment/index.php?action=register">Register</a>
            <?php endif; ?>
        </nav>
    </header>
    <main>