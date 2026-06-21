<?php
session_start();
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_pesanan = $_POST['id_pesanan'];
    $metode_pengambilan = $_POST['metode_pengambilan'];
    $alamat_kirim = mysqli_real_escape_string($conn, $_POST['alamat_kirim']);
    $tanggal_kirim = $_POST['tanggal_kirim'];
    $jam_kirim = $_POST['jam_kirim'];

    $query = "INSERT INTO Pengiriman (id_pesanan, metode_pengambilan, alamat_kirim, tanggal_kirim, jam_kirim) 
              VALUES ('$id_pesanan', '$metode_pengambilan', '$alamat_kirim', '$tanggal_kirim', '$jam_kirim')";
    
    if (mysqli_query($conn, $query)) {
        header("Location: pembayaran.php?id_pesanan=" . $id_pesanan);
        exit;
    }
}