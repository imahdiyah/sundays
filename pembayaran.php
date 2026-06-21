<?php
session_start();
require 'koneksi.php';

// Proteksi Halaman
if(!isset($_SESSION['id_pelanggan']) || !isset($_GET['id_pesanan'])){
    header("Location: keranjang.php");
    exit;
}

$id_pesanan = $_GET['id_pesanan'];

// Ambil total harga dari tabel Pesanan untuk nominal yang harus dibayar
$query = "SELECT total_harga FROM Pesanan WHERE id_pesanan = '$id_pesanan'";
$result = mysqli_query($conn, $query);
$pesanan = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - Sunday's Sweet Bites</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    
    <style>
        .payment-box {
            max-width: 450px;
            margin: 60px auto;
            background: white;
            padding: 35px;
            border-radius: 16px;
            box-shadow: 0 4px 25px rgba(0,0,0,0.06);
            font-family: 'Poppins', sans-serif;
            border: 1px solid #f3f4f6;
        }
        .payment-box h2 {
            font-size: 22px;
            font-weight: 600;
            color: #333;
            text-align: center;
            margin-bottom: 5px;
        }
        .total-tagihan {
            text-align: center;
            font-size: 26px;
            font-weight: 700;
            color: #d97706;
            margin: 20px 0;
            background: #fef3c7;
            padding: 10px;
            border-radius: 8px;
        }
        .method-options {
            margin-bottom: 25px;
        }
        .method-options label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            color: #444;
            margin-bottom: 10px;
        }
        .radio-group {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .radio-item {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
        }
        .radio-item:hover {
            border-color: #d97706;
            background: #fffbeb;
        }
        .radio-item input {
            margin-right: 12px;
            accent-color: #d97706;
        }
        .btn-pay {
            width: 100%;
            background: #22c55e;
            color: white;
            border: none;
            padding: 14px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
        }
        .btn-pay:hover {
            background: #16a34a;
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="logo">🍪 Sunday's Sweet Bites</div>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="order.php">Order</a></li>
            <li><a href="riwayat.php">Riwayat Order</a></li>
        </ul>
    </nav>

    <div class="payment-box">
        <h2> Metode Pembayaran</h2>
        <p style="text-align: center; color: #666; font-size: 13px;">Silakan pilih metode pembayaran pilihanmu</p>
        
        <div class="total-tagihan">
            Rp <?php echo number_format($pesanan['total_harga'], 0, ',', '.'); ?>
        </div>
        
        <form method="POST" action="proses-pembayaran.php">
            <input type="hidden" name="id_pesanan" value="<?php echo $id_pesanan; ?>">
            <input type="hidden" name="jumlah_bayar" value="<?php echo $pesanan['total_harga']; ?>">

            <div class="method-options">
                <label>Pilih Metode Pembayaran:</label>
                <div class="radio-group">
                    <label class="radio-item">
                        <input type="radio" name="metode_pembayaran" value="Cash" checked>
                        <span>💵 Cash / COD (Bayar saat terima kue)</span>
                    </label>
                    <label class="radio-item">
                        <input type="radio" name="metode_pembayaran" value="Transfer">
                        <span>🏦 Transfer Bank (E-Wallet / QRIS / M-Banking)</span>
                    </label>
                </div>
            </div>

            <button type="submit" class="btn-pay">Konfirmasi Pembayaran</button>
        </form>
    </div>

    <footer>
        <h3>Sunday's Sweet Bites</h3>
        <p>© 2026 Sunday's Sweet Bites</p>
    </footer>

</body>
</html>