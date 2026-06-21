<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['id_pelanggan']) || empty($_SESSION['cart_po'])) {
    header("Location: keranjang.php");
    exit;
}

$id_pelanggan = $_SESSION['id_pelanggan'];
$total_harga = $_POST['total_harga'];

// 1. Buat Nota Pesanan Utama
$query_pesanan = "INSERT INTO Pesanan (id_pelanggan, total_harga, status_pesanan) VALUES ('$id_pelanggan', '$total_harga', 'Menunggu Pembayaran')";
mysqli_query($conn, $query_pesanan);
$id_pesanan_baru = mysqli_insert_id($conn);

// 2. Pindahkan item ke Detail_Pesanan
foreach ($_SESSION['cart_po'] as $id_kue => $jumlah) {
    $query_kue = "SELECT harga, stok FROM Produk_Kue WHERE id_kue = '$id_kue'";
    $res_kue = mysqli_query($conn, $query_kue);
    $data_kue = mysqli_fetch_assoc($res_kue);
    
    $harga_satuan = $data_kue['harga'];
    $subtotal = $harga_satuan * $jumlah;

    mysqli_query($conn, "INSERT INTO Detail_Pesanan (id_pesanan, id_kue, jumlah, harga_satuan, subtotal) VALUES ('$id_pesanan_baru', '$id_kue', '$jumlah', '$harga_satuan', '$subtotal')");
    
    $stok_baru = $data_kue['stok'] - $jumlah;
    mysqli_query($conn, "UPDATE Produk_Kue SET stok = '$stok_baru' WHERE id_kue = '$id_kue'");
}

unset($_SESSION['cart_po']);

// 3. Lanjut ke Halaman Pengiriman PO yang ada Kalendernya
header("Location: pengiriman-po.php?id_pesanan=" . $id_pesanan_baru);
exit;