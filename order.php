<?php
session_start();

// Proteksi Halaman: Jika belum login, paksa ke halaman signin.php
if(!isset($_SESSION['id_pelanggan'])){
    header("Location: signin.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order - Sunday's Sweet Bites</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css"> </head>
<body>

    <nav class="navbar">
        <div class="logo">
            🍪 Sunday's Sweet Bites
        </div>

        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="order.php">Order</a></li>
            <li><a href="contact.html">Contact Us</a></li>
            <li><a href="about.html">About Us</a></li>
            <li><a href="riwayat.php">Riwayat Order</a></li>
            
            <li><span class="user-info">Halo, <?php echo $_SESSION['nama_pelanggan']; ?>!</span></li>
            <li><a href="logout.php" class="auth-btn">Logout</a></li>
        </ul>
    </nav>

    <section class="order-header">
        <h1>Choose Your Order Type</h1>
        <p>
            Select whether you want ready stock products
            or pre-order products.
        </p>
    </section>

    <section class="order-section">

        <a href="ready-stock.php" class="order-card">
            <div class="card-icon">🍪</div>
            <h2>Ready Stock</h2>
            <p>Products available immediately.</p>
        </a>

        <a href="preorder.php" class="order-card">
            <div class="card-icon">🎂</div>
            <h2>Pre Order</h2>
            <p>Order special products in advance.</p>
        </a>

    </section>

    <footer>
        <h3>Sunday's Sweet Bites</h3>
        <p>Homemade cookies & desserts made with love.</p>
        <p>© 2026 Sunday's Sweet Bites</p>
    </footer>
    
</body>
</html>