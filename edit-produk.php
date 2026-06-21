<?php
session_start();
require 'koneksi.php';

// Proteksi Halaman
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: signin.php");
    exit();
}

// Mengambil ID Kue dari URL
if (!isset($_GET['id'])) {
    header("Location: admin.php");
    exit();
}

$id_kue = $_GET['id'];

// Ambil data kue lama berdasarkan id_kue
$query = "SELECT * FROM Produk_Kue WHERE id_kue = '$id_kue'";
$result = mysqli_query($conn, $query);
$kue = mysqli_fetch_assoc($result);

if (!$kue) {
    echo "<script>alert('Data kue tidak ditemukan!'); window.location.href='admin.php';</script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk - Sunday's Sweet Bites</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background-color: #f4f6f9; padding: 40px 20px; }
        .edit-box { max-width: 600px; margin: 0 auto; background: white; padding: 35px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        h2 { font-size: 22px; margin-bottom: 25px; color: #1e293b; text-align: center; }
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; font-size: 14px; font-weight: 500; margin-bottom: 6px; color: #475569; }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 11px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; }
        .form-group input:focus, .form-group select:focus { outline: none; border-color: #d97706; }
        .flex-buttons { display: flex; gap: 15px; margin-top: 25px; }
        .btn-save { flex: 2; background: #10b981; color: white; border: none; padding: 12px; border-radius: 6px; font-weight: 600; cursor: pointer; }
        .btn-cancel { flex: 1; background: #64748b; color: white; text-decoration: none; text-align: center; padding: 12px; border-radius: 6px; font-weight: 600; }
    </style>
</head>
<body>

    <div class="edit-box">
        <h2>✏️ Edit Data Kue: <?php echo $kue['nama_kue']; ?></h2>
        
        <form method="POST" action="proses-admin.php?aksi=edit_produk" enctype="multipart/form-data">
            <input type="hidden" name="id_kue" value="<?php echo $kue['id_kue']; ?>">
            <input type="hidden" name="foto_lama" value="<?php echo $kue['foto_kue']; ?>">

            <div class="form-group">
                <label>Nama Produk Kue</label>
                <input type="text" name="nama_kue" value="<?php echo $kue['nama_kue']; ?>" required>
            </div>

            <div class="form-group">
                <label>Kategori Menu</label>
                <select name="id_kategori" required>
                    <option value="1" <?php if($kue['id_kategori'] == 1) echo 'selected'; ?>>Ready Stock (Kue Instan)</option>
                    <option value="2" <?php if($kue['id_kategori'] == 2) echo 'selected'; ?>>Pre-Order (Kue Kustom)</option>
                </select>
            </div>

            <div class="form-group">
                <label>Jenis Dessert</label>
                <select name="jenis_kue" required>
                    <option value="Medium Cookies" <?php if($kue['jenis_kue'] == 'Medium Cookies') echo 'selected'; ?>>Medium Cookies</option>
                    <option value="Big Cookies" <?php if($kue['jenis_kue'] == 'Big Cookies') echo 'selected'; ?>>Big Cookies</option>
                    <option value="Brownies" <?php if($kue['jenis_kue'] == 'Brownies') echo 'selected'; ?>>Brownies</option>
                    <option value="Birthday Cookie" <?php if($kue['jenis_kue'] == 'Birthday Cookie') echo 'selected'; ?>>Birthday Cookie</option>
                    <option value="Cookie Jar" <?php if($kue['jenis_kue'] == 'Cookie Jar') echo 'selected'; ?>>Cookie Jar</option>
                </select>
            </div>

            <div class="form-group">
                <label>Harga Satuan (Rp)</label>
                <input type="number" name="harga" value="<?php echo $kue['harga']; ?>" required>
            </div>

            <div class="form-group">
                <label>Sisa Stok (Pcs)</label>
                <input type="number" name="stok" value="<?php echo $kue['stok']; ?>" required>
            </div>

            <div class="form-group">
                <label>Deskripsi Singkat</label>
                <textarea name="deskripsi" rows="3" required><?php echo $kue['deskripsi']; ?></textarea>
            </div>

            <div class="form-group">
                <label>Foto Kue Saat Ini</label>
                <img src="img/<?php echo $kue['foto_kue']; ?>" style="width: 100px; height: 100px; object-fit: cover; border-radius: 6px; display: block; margin-bottom: 10px;">
                <label style="font-size:12px; color:#64748b; font-weight:400;">Ganti foto baru (Kosongkan jika tidak ingin mengubah foto):</label>
                <input type="file" name="foto_kue" accept="image/*">
            </div>

            <div class="flex-buttons">
                <a href="admin.php" class="btn-cancel">Batal</a>
                <button type="submit" class="btn-save">Simpan Perubahan </button>
            </div>
        </form>
    </div>

</body>
</html>