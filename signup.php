<?php
session_start();
require 'koneksi.php'; // Memanggil koneksi database

// Cek apakah tombol submit ditekan
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Menangkap data dari form HTML berdasarkan atribut 'name'
    $nama       = $_POST['nama_pelanggan'];
    $email      = $_POST['email'];
    $no_hp      = $_POST['no_hp'];
    $alamat     = $_POST['alamat'];
    $password   = $_POST['password'];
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
            echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
        }
    } else {
        echo "<script>alert('Password dan Konfirmasi Password tidak cocok!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Sunday's Sweet Bites</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css"> </head>
<body>

    <nav class="navbar">
        <div class="logo">
            🍪 Sunday's Sweet Bites
        </div>

        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="order.php">Order</a></li>
            <li><a href="contact.html">Contact Us</a></li>
            <li><a href="about.html">About Us</a></li>
            
            <?php if (isset($_SESSION['id_pelanggan'])): ?>
                <li><a href="riwayat.php">Riwayat Order</a></li>
                <li><span>Halo, <?php echo $_SESSION['nama_pelanggan']; ?>!</span></li>
                <li><a href="logout.php" class="auth-btn">Logout</a></li>
            <?php else: ?>
                <li><a href="signin.php" class="auth-btn">Sign In</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <section class="auth-section">
        <div class="auth-card">
            <h1>Create Account </h1>
            <p>Daftarkan akun untuk mulai.</p>

            <form method="POST" action="">

                <div class="input-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama_pelanggan" placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="input-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="Masukkan email" required>
                </div>

                <div class="input-group">
                    <label>Nomor HP</label>
                    <input type="tel" name="no_hp" placeholder="Masukkan nomor HP" required>
                </div>

                <div class="input-group">
                    <label>Alamat</label>
                    <input type="text" name="alamat" placeholder="Masukkan alamat " required>
                </div>

                <div class="input-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Buat password" required>
                </div>

                <div class="input-group">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="konfirmasi_password" placeholder="Ulangi password" required>
                </div>

                <button type="submit" class="auth-btn">Sign Up</button>

            </form>
            <div class="auth-footer">
                Sudah punya akun?
                <a href="signin.php">Sign In</a>
            </div>
        </div>
    </section>

    <footer>
        <h3>Sunday's Sweet Bites</h3>
        <p>Homemade cookies & desserts made with love.</p>
        <p>© 2026 Sunday's Sweet Bites</p>
    </footer>

</body>
</html>