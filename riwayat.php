<?php
session_start();
require 'koneksi.php';

// Proteksi Halaman
if(!isset($_SESSION['id_pelanggan'])){
    header("Location: signin.php");
    exit;
}

$id_pelanggan = $_SESSION['id_pelanggan'];

// 1. Ambil data pesanan DAN status_pembayaran dari tabel Pembayaran
$query = "SELECT p.id_pesanan, p.total_harga, p.status_pesanan, pem.tanggal_pembayaran, pem.status_pembayaran 
          FROM Pesanan p 
          LEFT JOIN Pembayaran pem ON p.id_pesanan = pem.id_pesanan 
          WHERE p.id_pelanggan = '$id_pelanggan' 
          ORDER BY p.id_pesanan DESC";

$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Order - Sunday's Sweet Bites</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    
    <style>
        .history-container {
            max-width: 1000px; /* Diperlebar sedikit agar muat 5 kolom */
            margin: 50px auto;
            padding: 0 20px;
            font-family: 'Poppins', sans-serif;
        }
        .history-card {
            background: white;
            padding: 35px;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        }
        .history-card h1 {
            font-size: 26px;
            color: #333;
            margin-bottom: 25px;
            text-align: center;
            font-weight: 600;
        }
        .modern-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .modern-table th {
            background-color: #d97706;
            color: white;
            padding: 12px;
            font-weight: 500;
            text-align: center;
            font-size: 14px;
        }
        .modern-table td {
            padding: 15px 12px;
            border-bottom: 1px solid #f3f4f6;
            text-align: center;
            color: #555;
            font-size: 14px;
        }
        
        /* 🎨 STYLE BADGE STATUS PESANAN */
        .status-badge {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }
        .status-menunggu { background-color: #e0f2fe; color: #0369a1; }
        .status-diproses { background-color: #fef3c7; color: #b45309; }
        .status-dikirim { background-color: #e0e7ff; color: #4338ca; }
        .status-selesai { background-color: #dcfce7; color: #15803d; }

        /* 💵 STYLE BADGE STATUS PEMBAYARAN */
        .pay-badge {
            padding: 4px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }
        .pay-lunas { background-color: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
        .pay-belum { background-color: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5; }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="logo">🍪 Sunday's Sweet Bites</div>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="order.php">Order</a></li>
            <li><a href="contact.html">Contact Us</a></li>
            <li><a href="about.html">About Us</a></li>
            <li><a href="riwayat.php" style="color: #d97706; font-weight:600;">Riwayat Order</a></li>
            <li><span class="user-info">Halo, <?php echo $_SESSION['nama_pelanggan']; ?>!</span></li>
            <li><a href="logout.php" class="auth-btn">Logout</a></li>
        </ul>
    </nav>

    <div class="history-container">
        <div class="history-card">
            <h1>Order History Kamu</h1>
            
            <table class="modern-table">
                <thead>
                    <tr>
                        <th>ID Order</th>
                        <th>Tanggal Transaksi</th>
                        <th>Total Belanja</th>
                        <th>Status Pembayaran</th> <th>Status Alur Pesanan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            
                            // 🔍 LOGIKA STATUS PESANAN
                            $status_db = $row['status_pesanan'];
                            if ($status_db == 'Menunggu Pembayaran') {
                                $badge_class = 'status-menunggu'; $status_text = 'Menunggu Pembayaran';
                            } elseif ($status_db == 'Diproses') {
                                $badge_class = 'status-diproses'; $status_text = 'Sedang Diproses';
                            } elseif ($status_db == 'Dikirim') {
                                $badge_class = 'status-dikirim'; $status_text = 'Sedang Dikirim';
                            } elseif ($status_db == 'Selesai') {
                                $badge_class = 'status-selesai'; $status_text = 'Selesai';
                            } else {
                                $badge_class = 'status-menunggu'; $status_text = $status_db;
                            }
                            
                            // 💵 LOGIKA STATUS PEMBAYARAN (SINKRON DENGAN DATA ADMIN)
                            $pay_db = $row['status_pembayaran'];
                            if ($pay_db == 'Lunas') {
                                $pay_class = 'pay-lunas'; $pay_text = 'Lunas';
                            } else {
                                $pay_class = 'pay-belum'; $pay_text = 'Belum Lunas';
                            }

                            $tanggal = ($row['tanggal_pembayaran']) ? date('d/m/Y', strtotime($row['tanggal_pembayaran'])) : date('d/m/Y');
                    ?>
                            <tr>
                                <td><strong>#ORD-<?php echo $row['id_pesanan']; ?></strong></td>
                                <td><?php echo $tanggal; ?></td>
                                <td style="font-weight: 500; color: #333;">Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?></td>
                                
                                <td>
                                    <span class="pay-badge <?php echo $pay_class; ?>">
                                        <?php echo $pay_text; ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="status-badge <?php echo $badge_class; ?>">
                                        <?php echo $status_text; ?>
                                    </span>
                                </td>
                            </tr>
                    <?php 
                        }
                    } else {
                        echo "<tr><td colspan='5' style='text-align:center; padding:30px; color:#999;'>Kamu belum pernah melakukan pemesanan.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>