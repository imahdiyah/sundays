<?php
session_start();
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_pesanan = $_POST['id_pesanan'];
    $metode_pembayaran = $_POST['metode_pembayaran']; // Menangkap 'Cash' atau 'Transfer'
    $jumlah_bayar = $_POST['jumlah_bayar'];
    $tanggal_pembayaran = date('Y-m-d H:i:s'); // Mengambil waktu detik ini
    
    // Logika Aturan Bisnis Nilai Status:
    // Jika Transfer -> Status Lunas, Status Pesanan langsung 'Diproses'
    // Jika Cash/COD -> Status Belum Lunas, Status Pesanan 'Menunggu Pembayaran' (baru lunas saat kurir menerima uang)
    if ($metode_pembayaran == 'Transfer') {
        $status_pembayaran = 'Lunas';
        $status_pesanan = 'Diproses';
    } else {
        $status_pembayaran = 'Belum Lunas';
        $status_pesanan = 'Menunggu Pembayaran';
    }

    // 1. Eksekusi query INSERT ke tabel Pembayaran sesuai struktur database kamu
    $query_pembayaran = "INSERT INTO Pembayaran (id_pesanan, tanggal_pembayaran, metode_pembayaran, jumlah_bayar, status_pembayaran) 
                         VALUES ('$id_pesanan', '$tanggal_pembayaran', '$metode_pembayaran', '$jumlah_bayar', '$status_pembayaran')";
    
    if (mysqli_query($conn, $query_pembayaran)) {
        
        // 2. Sinkronisasi: Update status_pesanan di tabel Pesanan utama agar datanya ikut berubah
        $query_update_pesanan = "UPDATE Pesanan SET status_pesanan = '$status_pesanan' WHERE id_pesanan = '$id_pesanan'";
        mysqli_query($conn, $query_update_pesanan);

        echo "<script>
                alert('Transaksi Berhasil! Pesanan kamu sudah resmi tercatat di database Sunday\'s Sweet Bites.');
                window.location.href='riwayat.php';
              </script>";
        exit;
    } else {
        echo "Gagal mencatat data pembayaran ke database: " . mysqli_error($conn);
    }
} else {
    header("Location: keranjang.php");
    exit;
}
?>