<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['id_pelanggan']) || empty($_SESSION['keranjang'])) {
    header("Location: ready-stock.php");
    exit;
}

$id_pelanggan = $_SESSION['id_pelanggan'];
$total_harga = $_POST['total_harga'];

// 1. Masukkan data ke tabel Pesanan utama
$query_pesanan = "INSERT INTO Pesanan (id_pelanggan, total_harga, status_pesanan) 
                  VALUES ('$id_pelanggan', '$total_harga', 'Menunggu Pembayaran')";
mysqli_query($conn, $query_pesanan);

// 2. Ambil ID Pesanan barusan yang otomatis terbuat (Auto Increment)
$id_pesanan_baru = mysqli_insert_id($conn);

// 3. Pindahkan semua produk dari session keranjang ke tabel Detail_Pesanan
foreach ($_SESSION['keranjang'] as $id_kue => $jumlah) {
    
    // Ambil harga satuan dari database
    $query_kue = "SELECT harga, stok FROM Produk_Kue WHERE id_kue = '$id_kue'";
    $res_kue = mysqli_query($conn, $query_kue);
    $data_kue = mysqli_fetch_assoc($res_kue);
    
    $harga_satuan = $data_kue['harga'];
    $subtotal = $harga_satuan * $jumlah;

    // Masukkan ke tabel Detail_Pesanan
    $query_detail = "INSERT INTO Detail_Pesanan (id_pesanan, id_kue, jumlah, harga_satuan, subtotal) 
                     VALUES ('$id_pesanan_baru', '$id_kue', '$jumlah', '$harga_satuan', '$subtotal')";
    mysqli_query($conn, $query_detail);

    // Potong stok produk di database secara otomatis agar tidak over-selling
    $stok_baru = $data_kue['stok'] - $jumlah;
    $query_update_stok = "UPDATE Produk_Kue SET stok = '$stok_baru' WHERE id_kue = '$id_kue'";
    mysqli_query($conn, $query_update_stok);
}

// 4. Bersihkan isi keranjang karena sudah resmi dipesan
unset($_SESSION['keranjang']);

// 5. Alihkan user ke halaman pengiriman dengan membawa ID pesanan barunya
header("Location: pengiriman.php?id_pesanan=" . $id_pesanan_baru);
exit;
?>