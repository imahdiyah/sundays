<?php
session_start();
require 'koneksi.php';

if(!isset($_SESSION['id_pelanggan']) || !isset($_GET['id_pesanan'])){
    header("Location: keranjang.php");
    exit;
}

$id_pesanan = $_GET['id_pesanan'];
$tanggal_minimal = date('Y-m-d', strtotime('+1 day'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Pre-Order - Sunday's Sweet Bites</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    
    <style>
        .shipping-box {
            max-width: 550px;
            margin: 50px auto;
            background: white;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 4px 25px rgba(0,0,0,0.06);
            font-family: 'Poppins', sans-serif;
            border: 1px solid #fae8ff;
        }
        .shipping-box h1 { font-size: 24px; color: #333; margin-bottom: 10px; text-align: center; font-weight: 600; }
        .shipping-box p { text-align: center; color: #666; font-size: 14px; margin-bottom: 30px; }
        .form-group { margin-bottom: 22px; }
        .form-group label { display: block; font-size: 14px; font-weight: 500; color: #444; margin-bottom: 8px; }
        .form-group select, .form-group input, .form-group textarea {
            width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;
            font-family: 'Poppins', sans-serif; font-size: 14px; box-sizing: border-box;
        }
        .form-group select:focus, .form-group input:focus, .form-group textarea:focus {
            border-color: #d97706; outline: none;
        }
        .btn-save {
            width: 100%; background: #d97706; color: white; border: none; padding: 14px;
            border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; margin-top: 10px;
        }
        .btn-save:hover { background: #b45309; }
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

    <div class="shipping-box">
        <h1>📅 Atur Jadwal Pre-Order</h1>
        <p>Kue kustom kamu akan diproduksi secara higienis sesuai pilihan tanggal di bawah ini.</p>
        
        <form method="POST" action="proses-pengiriman-po.php">
            <input type="hidden" name="id_pesanan" value="<?php echo $id_pesanan; ?>">

            <div class="form-group">
                <label for="metode_pengambilan">Metode Pengambilan</label>
                <select name="metode_pengambilan" id="metode_pengambilan" required>
                    <option value="Pickup">Pickup (Ambil Sendiri ke Toko)</option>
                    <option value="Delivery">Delivery (Diantarkan Kurir Toko)</option>
                </select>
            </div>

            <div class="form-group">
                <label for="alamat_kirim">Alamat Lengkap / Catatan Lokasi</label>
                <textarea name="alamat_kirim" id="alamat_kirim" rows="3" placeholder="Isi alamat lengkap pengiriman. Jika memilih Pickup, cukup ketik 'Ambil di toko'." required></textarea>
            </div>

            <div class="form-group">
                <label for="tanggal_kirim">Pilih Tanggal Pengambilan Kue</label>
                <input type="date" name="tanggal_kirim" id="tanggal_kirim" min="<?php echo $tanggal_minimal; ?>" required>
            </div>

            <div class="form-group">
                <label for="jam_kirim">Pilih Jam Pengambilan Kue</label>
                <input type="time" name="jam_kirim" id="jam_kirim" required>
            </div>

            <button type="submit" class="btn-save">Simpan Jadwal Pengiriman ➔</button>
        </form>
    </div>

    <footer>
        <h3>Sunday's Sweet Bites</h3>
        <p>© 2026 Sunday's Sweet Bites</p>
    </footer>

</body>
</html>