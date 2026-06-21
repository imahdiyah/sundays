<?php
session_start();
require 'koneksi.php';

if (isset($_GET['aksi'])) {
    $aksi = $_GET['aksi'];

    // ==================== AKSI 1: TAMBAH PRODUK BARU ====================
    if ($aksi == 'tambah_produk') {
        $nama_kue = mysqli_real_escape_string($conn, $_POST['nama_kue']);
        $id_kategori = $_POST['id_kategori'];
        $jenis_kue = $_POST['jenis_kue'];
        $harga = $_POST['harga'];
        $stok = $_POST['stok'];
        $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

        $nama_file = $_FILES['foto_kue']['name'];
        $tmp_file = $_FILES['foto_kue']['tmp_name'];
        $target_dir = "img/";
        
        if (move_uploaded_file($tmp_file, $target_dir . $nama_file)) {
            $query = "INSERT INTO Produk_Kue (id_kategori, nama_kue, deskripsi, harga, stok, foto_kue, jenis_kue) 
                      VALUES ('$id_kategori', '$nama_kue', '$deskripsi', '$harga', '$stok', '$nama_file', '$jenis_kue')";
            
            if (mysqli_query($conn, $query)) {
                echo "<script>
                        alert('Sukses! Kue baru berhasil dipasang di katalog toko.');
                        window.location.href='admin.php';
                      </script>";
                exit;
            }
        } else {
            echo "Gagal mengunggah foto produk kue. Pastikan folder 'img/' tersedia.";
        }

    // ==================== AKSI 2: UPDATE STATUS TRANSAKSI ====================
    } elseif ($aksi == 'update_status') {
        $id_pesanan = $_POST['id_pesanan'];
        $status_pembayaran = $_POST['status_pembayaran'];
        $status_pesanan = $_POST['status_pesanan'];

        // 1. Update status pembayaran di tabel Pembayaran
        $query_pay = "UPDATE Pembayaran SET status_pembayaran = '$status_pembayaran' WHERE id_pesanan = '$id_pesanan'";
        mysqli_query($conn, $query_pay);

        // 2. Update status pesanan/pengiriman utama di tabel Pesanan
        $query_order = "UPDATE Pesanan SET status_pesanan = '$status_pesanan' WHERE id_pesanan = '$id_pesanan'";
        
        if (mysqli_query($conn, $query_order)) {
            echo "<script>
                    alert('Status Pembayaran & Pengiriman berhasil diperbarui!');
                    window.location.href='admin.php';
                  </script>";
            exit;
        } else {
            echo "Gagal memperbarui status: " . mysqli_error($conn);
        }

    // ==================== AKSI 3: EDIT PRODUK KUE (UPDATE) ====================
    } elseif ($aksi == 'edit_produk') {
        $id_kue = $_POST['id_kue'];
        $nama_kue = mysqli_real_escape_string($conn, $_POST['nama_kue']);
        $id_kategori = $_POST['id_kategori'];
        $jenis_kue = $_POST['jenis_kue'];
        $harga = $_POST['harga'];
        $stok = $_POST['stok'];
        $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
        $foto_lama = $_POST['foto_lama'];

        if (!empty($_FILES['foto_kue']['name'])) {
            $nama_file = $_FILES['foto_kue']['name'];
            $tmp_file = $_FILES['foto_kue']['tmp_name'];
            $target_dir = "img/";
            
            move_uploaded_file($tmp_file, $target_dir . $nama_file);
            $foto_final = $nama_file;
        } else {
            $foto_final = $foto_lama; // Tetap pakai foto lama kalau tidak ganti
        }

        $query_update = "UPDATE Produk_Kue 
                         SET id_kategori = '$id_kategori', 
                             nama_kue = '$nama_kue', 
                             deskripsi = '$deskripsi', 
                             harga = '$harga', 
                             stok = '$stok', 
                             foto_kue = '$foto_final', 
                             jenis_kue = '$jenis_kue' 
                         WHERE id_kue = '$id_kue'";

        if (mysqli_query($conn, $query_update)) {
            echo "<script>
                    alert('Sukses! Data produk kue berhasil diperbarui.');
                    window.location.href='admin.php';
                  </script>";
            exit;
        } else {
            echo "Gagal memperbarui produk kue: " . mysqli_error($conn);
        }
    }
} else {
    header("Location: admin.php");
    exit;
}
?>