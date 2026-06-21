<?php
session_start();
require 'koneksi.php';

if (isset($_POST['id_kue']) && isset($_POST['jumlah'])) {
    $id_kue = $_POST['id_kue'];
    $jumlah = intval($_POST['jumlah']);

    // Cari tahu id_kategori dari produk ini di database
    $query = "SELECT id_kategori FROM Produk_Kue WHERE id_kue = '$id_kue'";
    $result = mysqli_query($conn, $query);
    $kue = mysqli_fetch_assoc($result);

    // KONDISI 1: JIKA KUE READY STOCK (id_kategori = 1)
    if ($kue['id_kategori'] == 1) {
        if (!isset($_SESSION['cart_ready'])) {
            $_SESSION['cart_ready'] = [];
        }
        
        if (isset($_SESSION['cart_ready'][$id_kue])) {
            $_SESSION['cart_ready'][$id_kue] += $jumlah;
        } else {
            $_SESSION['cart_ready'][$id_kue] = $jumlah;
        }
        $redirect_page = 'ready-stock.php';

    // KONDISI 2: JIKA KUE PRE-ORDER (id_kategori = 2)
    } else {
        if (!isset($_SESSION['cart_po'])) {
            $_SESSION['cart_po'] = [];
        }
        
        if (isset($_SESSION['cart_po'][$id_kue])) {
            $_SESSION['cart_po'][$id_kue] += $jumlah;
        } else {
            $_SESSION['cart_po'][$id_kue] = $jumlah;
        }
        $redirect_page = 'preorder.php';
    }

    echo "<script>
            alert('Produk berhasil dimasukkan ke keranjang');
            window.location.href='$redirect_page';
          </script>";
} else {
    header("Location: index.php");
    exit;
}
?>