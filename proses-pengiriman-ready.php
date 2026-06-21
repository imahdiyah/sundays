<?php
session_start();
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_pesanan = $_POST['id_pesanan'];
    $metode_pengambilan = $_POST['metode_pengambilan'];
    $alamat_kirim = mysqli_real_escape_string($conn, $_POST['alamat_kirim']);
    
    // OTOMATIS: Set tanggal kirim adalah HARI INI saat dia memesan barang ready stock
    $tanggal_kirim = date('Y-m-d');
    
    // Menangkap input jam penjemputan dari form
    $jam_kirim = $_POST['jam_kirim'];

    // Query INSERT ke database Pengiriman Sunday's Sweet Bites
    $query = "INSERT INTO Pengiriman (id_pesanan, metode_pengambilan, alamat_kirim, tanggal_kirim, jam_kirim) 
              VALUES ('$id_pesanan', '$metode_pengambilan', '$alamat_kirim', '$tanggal_kirim', '$jam_kirim')";
    
    if (mysqli_query($conn, $query)) {
        // Lanjut lempar ke alur halaman pembayaran
        header("Location: pembayaran.php?id_pesanan=" . $id_pesanan);
        exit;
    } else {
        echo "Gagal menyimpan data pengiriman ready stock: " . mysqli_error($conn);
    }
}