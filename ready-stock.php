<?php
session_start();
require 'koneksi.php';

// Proteksi Halaman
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
    <title>Ready Stock - Sunday's Sweet Bites</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    
    <style>
        /* 🛠️ PERBAIKAN UKURAN GRID DAN GAMBAR: DIKUNCI BIAR TIDAK MELAR */
        .produk-grid {
            display: grid;
            /* Mengunci lebar kolom di 220px pas agar serasi dengan Pre Order */
            grid-template-columns: repeat(auto-fill, 220px); 
            gap: 25px;
            padding: 30px 0;
            justify-content: center; /* Membuat produk berjejer rapi di tengah halaman */
        }
        
        .produk-card {
            background: white;
            border-radius: 12px;
            padding: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border: 1px solid #f3f4f6;
            text-align: center;
            width: 220px; /* Lebar kotak kartu dikunci permanen */
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .produk-card img {
         width: 120px;             /* Kunci lebar gambar menjadi lebih kecil */
        height: 120px;            /* Kunci tinggi gambar agar seimbang (1:1) */
        object-fit: contain;      /* Menjaga kue bulat tidak gepeng atau terpotong */
        margin: 0 auto 15px auto; /* Memaksa posisi gambar pas di tengah kartu */
        display: block;
        }

        .produk-card h3 {
            font-size: 15px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .produk-card p {
            font-size: 12px;
            line-height: 1.4;
        }

        /* 🏷️ Styling Badge Informasi Stok */
        .stok-badge {
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 12px;
            display: inline-block;
            padding: 4px 12px;
            border-radius: 6px;
        }
        .stok-tersedia { background-color: #f0fdf4; color: #16a34a; }
        .stok-menipis { background-color: #fffbeb; color: #d97706; }
        .stok-habis { background-color: #fef2f2; color: #dc2626; }

        .order-btn:disabled {
            background-color: #cbd5e1 !important;
            color: #94a3b8 !important;
            cursor: not-allowed;
            border: none;
        }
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
            <li><a href="riwayat.php">Riwayat Order</a></li>
            <li><span class="user-info">Halo, <?php echo $_SESSION['nama_pelanggan']; ?>!</span></li>
            
            <li>
                <a href="keranjang.php" title="Keranjang Belanja" style="font-size: 20px; display: inline-block; vertical-align: middle; margin-right: 10px;">
                    🛒
                </a>
            </li>
            
            <li><a href="logout.php" class="auth-btn">Logout</a></li>
        </ul>
    </nav>

    <?php if (isset($_GET['jenis'])): 
        $jenis_terpilled = $_GET['jenis']; 
    ?>
        <section class="produk-page" style="max-width: 1200px; margin: 0 auto; padding: 40px 20px;">
            <h1><?php echo $jenis_terpilled; ?></h1>
            <p style="margin-bottom: 20px;">Daftar menu fresh yang tersedia hari ini.</p>
            
            <a href="ready-stock.php" class="detail-btn" style="margin-bottom: 40px; display: inline-block;">⬅ Kembali ke Pilihan</a>

            <div class="produk-grid">
                <?php
                $query = "SELECT * FROM Produk_Kue WHERE id_kategori = 1 AND jenis_kue = '$jenis_terpilled'";
                $result = mysqli_query($conn, $query);

                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        
                        $sisa_stok = $row['stok'];
                        if ($sisa_stok <= 0) {
                            $stok_class = 'stok-habis'; $stok_text = 'Stok Habis';
                        } elseif ($sisa_stok <= 5) {
                            $stok_class = 'stok-menipis'; $stok_text = 'Sisa Stok: ' . $sisa_stok . ' Pcs';
                        } else {
                            $stok_class = 'stok-tersedia'; $stok_text = 'Stok Ready: ' . $sisa_stok . ' Pcs';
                        }
                ?>
                        <div class="produk-card">
                            <img src="img/<?php echo $row['foto_kue']; ?>" alt="<?php echo $row['nama_kue']; ?>">
                            
                            <h3><?php echo $row['nama_kue']; ?></h3>
                            <p style="color: #666; font-size: 14px; margin-bottom: 10px;"><?php echo $row['deskripsi']; ?></p>
                            <h4 style="color: #d97706; margin-bottom: 5px;">Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></h4>
                            
                            <div class="stok-badge <?php echo $stok_class; ?>">
                                <?php echo $stok_text; ?>
                            </div>
                            
                            <form method="POST" action="tambah-keranjang.php">
                                <input type="hidden" name="id_kue" value="<?php echo $row['id_kue']; ?>">
                                
                                <div class="input-group" style="margin-bottom: 10px;">
                                    <label style="font-size: 13px;">Jumlah (Pcs):</label>
                                    <input type="number" name="jumlah" value="<?php echo ($sisa_stok <= 0) ? 0 : 1; ?>" min="<?php echo ($sisa_stok <= 0) ? 0 : 1; ?>" max="<?php echo $sisa_stok; ?>" style="padding: 5px; text-align: center; width: 80px; margin: 0 auto;" <?php if($sisa_stok <= 0) echo 'disabled'; ?> required>
                                </div>
                                
                                <button type="submit" class="order-btn" style="width: 100%; background-color: #d97706;" <?php if($sisa_stok <= 0) echo 'disabled'; ?>>
                                    <?php echo ($sisa_stok <= 0) ? 'Sold Out' : 'Add to Cart'; ?>
                                </button>
                            </form>
                        </div>
                <?php
                    }
                } else {
                    echo "<p>Menu untuk jenis ini belum tersedia.</p>";
                }
                ?>
            </div>
        </section>

    <?php else: ?>
        <section class="category-page">
            <h1>Ready Stock Categories</h1>
            <p>Silakan pilih jenis dessert yang ingin kamu lihat hari ini:</p>
            
            <div class="category-grid">
                <a href="ready-stock.php?jenis=Medium Cookies" class="category-card">
                    <img src="img/mediumcookie.png" alt="Foto cookiejar" style="width: 100%; height: auto ; border-radius: 6px;">
                    <h3>Medium Cookies</h3>
                    <p>Various homemade regular size cookies.</p>
                </a>

                <a href="ready-stock.php?jenis=Big Cookies" class="category-card">
                    <img src="img/bigcookie.png" alt="Foto cookiejar" style="width: 60%; height: auto ; border-radius: 6px;">
                    <h3>Big Cookies</h3>
                    <p>Giant cookie packages with premium filling.</p>
                </a>

                <a href="ready-stock.php?jenis=Brownies" class="category-card">
                    <div class="category-img">🍫</div>
                    <h3>Brownies</h3>
                    <p>Fudgy and rich chocolate brownies collection.</p>
                </a>
            </div>
        </section>
    <?php endif; ?>

    <footer>
        <h3>Sunday's Sweet Bites</h3>
        <p>Homemade cookies & desserts made with love.</p>
        <p>© 2026 Sunday's Sweet Bites</p>
    </footer>

</body>
</html>