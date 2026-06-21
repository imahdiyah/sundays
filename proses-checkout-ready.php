<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['id_pelanggan']) || empty($_SESSION['cart_ready'])) {
    header("Location: keranjang.php");
    exit;
}

$id_pelanggan = $_SESSION['id_pelanggan'];
$total_harga = $_POST['total_harga'];

// 1. Buat Nota Pesanan Utama (Status: Menunggu Pembayaran)
$query_pesanan = "INSERT INTO Pesanan (id_pelanggan, total_harga, status_pesanan) VALUES ('$id_pelanggan', '$total_harga', 'Menunggu Pembayaran')";
mysqli_query($conn, $query_pesanan);
$id_pesanan_baru = mysqli_insert_id($conn);

// 2. Pindahkan item keranjang ke Detail_Pesanan & Potong Stok
foreach ($_SESSION['cart_ready'] as $id_kue => $jumlah) {
    $query_kue = "SELECT harga, stok FROM Produk_Kue WHERE id_kue = '$id_kue'";
    $res_kue = mysqli_query($conn, $query_kue);
    $data_kue = mysqli_fetch_assoc($res_kue);
    
    $harga_satuan = $data_kue['harga'];
    $subtotal = $harga_satuan * $jumlah;

    mysqli_query($conn, "INSERT INTO Detail_Pesanan (id_pesanan, id_kue, jumlah, harga_satuan, subtotal) VALUES ('$id_pesanan_baru', '$id_kue', '$jumlah', '$harga_satuan', '$subtotal')");
    
    $stok_baru = $data_kue['stok'] - $jumlah;
    mysqli_query($conn, "UPDATE Produk_Kue SET stok = '$stok_baru' WHERE id_kue = '$id_kue'");
}

// 3. Bersihkan keranjang ready stock
unset($_SESSION['cart_ready']);

// 4. Lanjut ke halaman Form Pengiriman Ready Stock
header("Location: pengiriman-ready.php?id_pesanan=" . $id_pesanan_baru);
exit;