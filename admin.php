<?php
session_start();
require 'koneksi.php';

// PENGUNCIAN HALAMAN: Hanya user dengan role 'admin' yang bisa lewat
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "<script>
            alert('Akses Ditolak! Halaman ini hanya boleh diakses oleh Admin.');
            window.location.href='signin.php';
          </script>";
    exit();
}

// 1. Ambil data pesanan gabungan dari tabel Pesanan, Pelanggan, Pembayaran, dan Pengiriman
$query_order = "SELECT p.id_pesanan, pl.nama_pelanggan, p.total_harga, p.status_pesanan, 
                       pem.status_pembayaran, pem.metode_pembayaran,
                       peng.metode_pengambilan, peng.alamat_kirim, peng.tanggal_kirim, peng.jam_kirim
                FROM Pesanan p
                JOIN pelanggan pl ON p.id_pelanggan = pl.id_pelanggan
                LEFT JOIN Pembayaran pem ON p.id_pesanan = pem.id_pesanan
                LEFT JOIN Pengiriman peng ON p.id_pesanan = peng.id_pesanan
                ORDER BY p.id_pesanan DESC";
$result_order = mysqli_query($conn, $query_order);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Sunday's Sweet Bites</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background-color: #f4f6f9; color: #333; }
        .admin-nav { background: #1e293b; color: white; padding: 15px 5%; display: flex; justify-content: space-between; align-items: center; }
        .admin-nav h2 { font-size: 20px; font-weight: 600; }
        .admin-nav a { color: #cbd5e1; text-decoration: none; font-size: 14px; }
        .container { max-width: 1300px; margin: 40px auto; padding: 0 20px; }
        .admin-grid { display: flex; gap: 30px; align-items: flex-start; margin-bottom: 30px; }
        .card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .form-panel { flex: 1; }
        .form-panel h3 { font-size: 18px; margin-bottom: 20px; color: #1e293b; border-bottom: 2px solid #f1f5f9; padding-bottom: 10px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-size: 13px; font-weight: 500; margin-bottom: 6px; color: #475569; }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; }
        .form-group input:focus, .form-group select:focus { outline: none; border-color: #d97706; }
        .btn-submit { width: 100%; background: #d97706; color: white; border: none; padding: 12px; border-radius: 6px; font-weight: 600; cursor: pointer; margin-top: 10px; }
        .btn-submit:hover { background: #b45309; }
        .table-panel { flex: 2.5; }
        .table-panel h3 { font-size: 18px; margin-bottom: 20px; color: #1e293b; }
        .admin-table { width: 100%; border-collapse: collapse; text-align: left; }
        .admin-table th { background: #f8fafc; padding: 12px; font-size: 13px; color: #64748b; border-bottom: 2px solid #cbd5e1; }
        .admin-table td { padding: 15px 12px; border-bottom: 1px solid #e2e8f0; font-size: 13px; vertical-align: top; }
        .select-status { padding: 5px; border-radius: 4px; border: 1px solid #cbd5e1; font-size: 12px; background: #fff; cursor: pointer; }
        .btn-update { background: #10b981; color: white; border: none; padding: 4px 8px; border-radius: 4px; font-size: 11px; cursor: pointer; margin-top: 5px; display: block; }
        .btn-update:hover { background: #059669; }
        .info-pax { font-size: 11px; color: #64748b; line-height: 1.4; margin-top: 4px; }
    </style>
</head>
<body>

    <nav class="admin-nav">
        <h2>⚙️ Sunday's Sweet Bites — Admin Panel</h2>
        <a href="index.php" target="_blank">Lihat Toko Utama ➔</a>
    </nav>

    <div class="container">
        
        <div class="admin-grid">
            
            <div class="card form-panel">
                <h3>🍪 Tambah Produk Baru</h3>
                <form method="POST" action="proses-admin.php?aksi=tambah_produk" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Nama Produk Kue</label>
                        <input type="text" name="nama_kue" placeholder="Contoh: Choco Lava Big Cookie" required>
                    </div>
                    <div class="form-group">
                        <label>Kategori Menu</label>
                        <select name="id_kategori" required>
                            <option value="1">Ready Stock </option>
                            <option value="2">Pre-Order </option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Jenis Dessert</label>
                        <select name="jenis_kue" required>
                            <option value="Medium Cookies">Medium Cookies</option>
                            <option value="Big Cookies">Big Cookies</option>
                            <option value="Brownies">Brownies</option>
                            <option value="Birthday Cookie">Birthday Cookie</option>
                            <option value="Cookie Jar">Cookie Jar</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Harga Satuan (Rp)</label>
                        <input type="number" name="harga" placeholder="Contoh: 15000" required>
                    </div>
                    <div class="form-group">
                        <label>Stok Awal (Pcs)</label>
                        <input type="number" name="stok" placeholder="Contoh: 20" required>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi Singkat</label>
                        <textarea name="deskripsi" rows="3" placeholder="Jelaskan kelezatan bahan kue..." required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Foto Produk Kue</label>
                        <input type="file" name="foto_kue" accept="image/*" required>
                    </div>
                    <button type="submit" class="btn-submit">Posting Produk Kue</button>
                </form>
            </div>

            <div class="card table-panel">
                <h3> Kelola Transaksi & Pengiriman Pelanggan</h3>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Nota & Nama</th>
                            <th>Total Tagihan</th>
                            <th>Status Pembayaran</th>
                            <th>Detail Pengiriman & Logistik</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($result_order) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($result_order)): ?>
                                <tr>
                                    <td>
                                        <strong>#ORD-<?php echo $row['id_pesanan']; ?></strong><br>
                                        <span style="color:#475569; font-weight:500;"><?php echo $row['nama_pelanggan']; ?></span>
                                    </td>
                                    
                                    <td>Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?></td>
                                    
                                    <td>
                                        <form method="POST" action="proses-admin.php?aksi=update_status">
                                            <input type="hidden" name="id_pesanan" value="<?php echo $row['id_pesanan']; ?>">
                                            
                                            <select name="status_pembayaran" class="select-status">
                                                <option value="Belum Lunas" <?php if($row['status_pembayaran'] == 'Belum Lunas') echo 'selected'; ?>>❌ Belum Lunas</option>
                                                <option value="Lunas" <?php if($row['status_pembayaran'] == 'Lunas') echo 'selected'; ?>>✅ Lunas</option>
                                            </select>
                                            <span style="font-size:11px; color:#64748b; display:block; margin-top:2px;">Via: <?php echo $row['metode_pembayaran'] ?? '-'; ?></span>
                                    </td>
                                    
                                    <td>
                                            <select name="status_pesanan" class="select-status">
                                                <option value="Menunggu Pembayaran" <?php if($row['status_pesanan'] == 'Menunggu Pembayaran') echo 'selected'; ?>>Menunggu Pembayaran</option>
                                                <option value="Diproses" <?php if($row['status_pesanan'] == 'Diproses') echo 'selected'; ?>>Sedang Diproses</option>
                                                <option value="Dikirim" <?php if($row['status_pesanan'] == 'Dikirim') echo 'selected'; ?>>Sedang Dikirim</option>
                                                <option value="Selesai" <?php if($row['status_pesanan'] == 'Selesai') echo 'selected'; ?>>Selesai</option>
                                            </select>
                                            <button type="submit" class="btn-update">Update Status</button>
                                        </form>

                                        <div class="info-pax">
                                            <strong>Metode:</strong> <?php echo $row['metode_pengambilan'] ?? 'Belum isi'; ?><br>
                                            <strong>Jadwal:</strong> <?php echo ($row['tanggal_kirim']) ? date('d/m/Y', strtotime($row['tanggal_kirim'])) : '-'; ?> | Jam <?php echo $row['jam_kirim'] ?? '-'; ?><br>
                                            <strong>Alamat:</strong> <span style="font-style:italic; color:#334155;"><?php echo $row['alamat_kirim'] ?? '-'; ?></span>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="4" style="text-align:center; color:#999; padding:20px;">Belum ada pesanan masuk dari pelanggan.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div> <div style="display: flex; flex-direction: column; gap: 35px; margin-top: 20px;">
            
            <div class="card" style="width: 100%;">
                <h3 style="font-size: 18px; margin-bottom: 20px; color: #16a34a; border-bottom: 2px solid #bbf7d0; padding-bottom: 10px;"> Katalog Produk — Ready Stock</h3>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Foto</th>
                            <th>Nama Kue</th>
                            <th>Jenis Dessert</th>
                            <th>Harga Satuan</th>
                            <th>Sisa Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query_ready = "SELECT * FROM Produk_Kue WHERE id_kategori = 1 ORDER BY id_kue DESC";
                        $result_ready = mysqli_query($conn, $query_ready);
                        
                        if(mysqli_num_rows($result_ready) > 0):
                            while($kue = mysqli_fetch_assoc($result_ready)):
                        ?>
                            <tr>
                                <td><img src="img/<?php echo $kue['foto_kue']; ?>" style="width: 55px; height: 55px; object-fit: cover; border-radius: 6px;"></td>
                                <td>
                                    <strong><?php echo $kue['nama_kue']; ?></strong><br>
                                    <span style="font-size:11px; color:#64748b;"><?php echo substr($kue['deskripsi'], 0, 60) . '...'; ?></span>
                                </td>
                                <td style="font-weight: 500; color: #475569;"><?php echo $kue['jenis_kue']; ?></td>
                                <td style="font-weight:500;">Rp <?php echo number_format($kue['harga'], 0, ',', '.'); ?></td>
                                <td>
                                    <span style="font-weight:600; color: <?php echo ($kue['stok'] > 0) ? '#16a34a' : '#dc2626'; ?>;">
                                        <?php echo $kue['stok']; ?> Pcs
                                    </span>
                                </td>
                                <td>
                                    <a href="edit-produk.php?id=<?php echo $kue['id_kue']; ?>" style="display:inline-block; background:#d97706; color:white; text-decoration:none; padding:6px 12px; border-radius:6px; font-size:12px; font-weight:600;">✏️ Edit Kue</a>
                                </td>
                            </tr>
                        <?php 
                            endwhile;
                        else: 
                        ?>
                            <tr><td colspan="6" style="text-align:center; color:#999; padding:20px;">Belum ada katalog menu untuk Ready Stock.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="card" style="width: 100%;">
                <h3 style="font-size: 18px; margin-bottom: 20px; color: #d97706; border-bottom: 2px solid #fed7aa; padding-bottom: 10px;">Katalog Produk — Pre-Order</h3>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Foto</th>
                            <th>Nama Kue</th>
                            <th>Jenis Dessert</th>
                            <th>Harga Satuan</th>
                            <th>Kuota Slot PO</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query_po = "SELECT * FROM Produk_Kue WHERE id_kategori = 2 ORDER BY id_kue DESC";
                        $result_po = mysqli_query($conn, $query_po);
                        
                        if(mysqli_num_rows($result_po) > 0):
                            while($kue = mysqli_fetch_assoc($result_po)):
                        ?>
                            <tr>
                                <td><img src="img/<?php echo $kue['foto_kue']; ?>" style="width: 55px; height: 55px; object-fit: cover; border-radius: 6px;"></td>
                                <td>
                                    <strong><?php echo $kue['nama_kue']; ?></strong><br>
                                    <span style="font-size:11px; color:#64748b;"><?php echo substr($kue['deskripsi'], 0, 60) . '...'; ?></span>
                                </td>
                                <td style="font-weight: 500; color: #475569;"><?php echo $kue['jenis_kue']; ?></td>
                                <td style="font-weight:500;">Rp <?php echo number_format($kue['harga'], 0, ',', '.'); ?></td>
                                <td>
                                    <span style="font-weight:600; color: <?php echo ($kue['stok'] > 0) ? '#1e293b' : '#dc2626'; ?>;">
                                        <?php echo $kue['stok']; ?> Slot
                                    </span>
                                </td>
                                <td>
                                    <a href="edit-produk.php?id=<?php echo $kue['id_kue']; ?>" style="display:inline-block; background:#d97706; color:white; text-decoration:none; padding:6px 12px; border-radius:6px; font-size:12px; font-weight:600;">✏️ Edit Kue</a>
                                </td>
                            </tr>
                        <?php 
                            endwhile;
                        else: 
                        ?>
                            <tr><td colspan="6" style="text-align:center; color:#999; padding:20px;">Belum ada katalog menu untuk Pre-Order.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div> </div> </body>
</html>