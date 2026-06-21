<?php
session_start();
require 'koneksi.php'; // Memanggil koneksi database

// Cek apakah tombol submit ditekan
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Menangkap data dari form HTML
    $nama = $_POST['nama_pelanggan'];
    $email = $_POST['email'];
    $no_hp = $_POST['no_hp'];
    $alamat = $_POST['alamat'];
    $password = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi_password'];

    // 1. Validasi apakah password & konfirmasi sama
    if ($password === $konfirmasi) {
        
        // 2. Enkripsi password menggunakan password_hash()
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Mengambil tanggal hari ini
        $tanggal_daftar = date('Y-m-d');

        // 3. Query untuk menyimpan ke tabel Pelanggan
        $query = "INSERT INTO pelanggan (nama_pelanggan, no_hp, email, password, alamat, tanggal_daftar) 
                  VALUES ('$nama', '$no_hp', '$email', '$hashed_password', '$alamat', '$tanggal_daftar')";
        
        // Eksekusi query
        if (mysqli_query($conn, $query)) {
            // Jika berhasil, munculkan alert dan arahkan ke halaman login
            echo "<script>
                    alert('Registrasi berhasil! Silakan login.'); 
                    window.location.href='signin.php';
                  </script>";
        } else {
            echo "Error: " . $query . "<br>" . mysqli_error($conn);
        }
    } else {
        echo "<script>alert('Password dan Konfirmasi Password tidak cocok!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
...