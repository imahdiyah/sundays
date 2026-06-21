<?php
session_start();
require 'koneksi.php';

if(!isset($_SESSION['id_pelanggan'])){
    header("Location: signin.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Keranjang Belanja - Sunday's Sweet Bites</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .cart-page-container { max-width: 1100px; margin: 40px auto; padding: 0 20px; font-family: 'Poppins', sans-serif; }
        .group-title { font-size: 22px; font-weight: 600; color: #333; margin-top: 40px; margin-bottom: 15px; display: flex; align-items: center; gap: 10px; border-bottom: 2px solid #f3f4f6; padding-bottom: 8px; }
        .cart-layout { display: flex; gap: 25px; margin-bottom: 30px; align-items: flex-start; }
        .items-list { flex: 2; display: flex; flex-direction: column; gap: 15px; }
        .item-card { display: flex; align-items: center; background: white; padding: 15px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); gap: 15px; }
        .item-card img { width: 80px; height: 80px; object-fit: cover; border-radius: 8px; }
        .summary-card { flex: 1; background: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.06); border: 1px solid #f3f4f6; }
        .checkout-btn { width: 100%; background: #d97706; color: white; border: none; padding: 12px; border-radius: 8px; font-size: 15px; font-weight: 600; cursor: pointer; margin-top: 15px; transition: background 0.3s; }
        .checkout-btn:hover { background: #b45309; }
        .empty-text { background: #f9fafb; padding: 20px; border-radius: 8px; text-align: center; color: #888; font-size: 14px; border: 1px dashed #e5e7eb; }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="logo">🍪 Sunday's Sweet Bites</div>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="order.php">Order</a></li>
            <li><a href="riwayat.php">Riwayat Order</a></li>
            <li><a href="logout.php" class="auth-btn">Logout</a></li>
        </ul>
    </nav>

    <div class="cart-page-container">
        <h1 style="font-size: 28px; font-weight: 600; color: #333;">Keranjang Belanja</h1>

        <!-- ==================== GRUP 1: READY STOCK ==================== -->
        <div class="group-title">Keranjang Ready Stock</div>
        <?php if (empty($_SESSION['cart_ready'])): ?>
            <div class="empty-text">Tidak ada produk ready stock di keranjang.</div>
        <?php else: ?>
            <div class="cart-layout">
                <div class="items-list">
                    <?php 
                    $total_ready = 0;
                    foreach ($_SESSION['cart_ready'] as $id_kue => $jumlah): 
                        $query = "SELECT * FROM Produk_Kue WHERE id_kue = '$id_kue'";
                        $result = mysqli_query($conn, $query);
                        $kue = mysqli_fetch_assoc($result);
                        $subtotal = $kue['harga'] * $jumlah;
                        $total_ready += $subtotal;
                    ?>
                        <div class="item-card">
                            <img src="img/<?php echo $kue['foto_kue']; ?>" alt="">
                            <div style="flex:2;">
                                <h3 style="font-size:16px; margin:0;"><?php echo $kue['nama_kue']; ?></h3>
                                <p style="color:#888; margin:5px 0 0 0; font-size:13px;">Rp <?php echo number_format($kue['harga'], 0, ',', '.'); ?></p>
                            </div>
                            <div style="font-size:14px; background:#f3f4f6; padding:4px 10px; border-radius:15px;"><?php echo $jumlah; ?> Pcs</div>
                            <div style="font-weight:600; color:#d97706; min-width:90px; text-align:right;">Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="summary-card">
                    <h4 style="margin:0 0 10px 0;">Ringkasan Ready Stock</h4>
                    <p style="display:flex; justify-content:space-between; font-size:14px; color:#555;">Subtotal: <span>Rp <?php echo number_format($total_ready, 0, ',', '.'); ?></span></p>
                    <p style="display:flex; justify-content:space-between; font-size:14px; color:#555;">Pengiriman: <span style="color:#22c55e; font-weight:500;">Bisa Hari Ini</span></p>
                    
                    <!-- Form Checkout Khusus Ready Stock -->
                    <form method="POST" action="proses-checkout-ready.php">
                        <input type="hidden" name="total_harga" value="<?php echo $total_ready; ?>">
                        <button type="submit" class="checkout-btn">Checkout Barang Ready ➔</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>


        <!-- ==================== GRUP 2: PRE-ORDER ==================== -->
        <div class="group-title" style="margin-top: 50px;">Keranjang Pre-Order</div>
        <?php if (empty($_SESSION['cart_po'])): ?>
            <div class="empty-text">Tidak ada produk kustom pre-order di keranjang.</div>
        <?php else: ?>
            <div class="cart-layout">
                <div class="items-list">
                    <?php 
                    $total_po = 0;
                    foreach ($_SESSION['cart_po'] as $id_kue => $jumlah): 
                        $query = "SELECT * FROM Produk_Kue WHERE id_kue = '$id_kue'";
                        $result = mysqli_query($conn, $query);
                        $kue = mysqli_fetch_assoc($result);
                        $subtotal = $kue['harga'] * $jumlah;
                        $total_po += $subtotal;
                    ?>
                        <div class="item-card">
                            <img src="img/<?php echo $kue['foto_kue']; ?>" alt="">
                            <div style="flex:2;">
                                <h3 style="font-size:16px; margin:0;"><?php echo $kue['nama_kue']; ?></h3>
                                <p style="color:#888; margin:5px 0 0 0; font-size:13px;">Rp <?php echo number_format($kue['harga'], 0, ',', '.'); ?></p>
                            </div>
                            <div style="font-size:14px; background:#f3f4f6; padding:4px 10px; border-radius:15px;"><?php echo $jumlah; ?> Pcs</div>
                            <div style="font-weight:600; color:#d97706; min-width:90px; text-align:right;">Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="summary-card" style="border-color: #ce2a0d;">
                    <h4 style="margin:0 0 10px 0;">Ringkasan Pre-Order</h4>
                    <p style="display:flex; justify-content:space-between; font-size:14px; color:#555;">Subtotal: <span>Rp <?php echo number_format($total_po, 0, ',', '.'); ?></span></p>
                    <p style="display:flex; justify-content:space-between; font-size:14px; color:#555;">Pemrosesan: <span style="color:#db2777; font-weight:500;">Butuh Jadwal</span></p>
                    
                    <!-- Form Checkout Khusus Pre-Order -->
                    <form method="POST" action="proses-checkout-po.php">
                        <input type="hidden" name="total_harga" value="<?php echo $total_po; ?>">
                        <button type="submit" class="checkout-btn" style="background:#db2777;">Atur Kalender Pemesanan ➔</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>

    </div>

</body>
</html>