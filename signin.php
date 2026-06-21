<?php
session_start();
require 'koneksi.php'; // Memanggil koneksi database

// Jika user sudah login, arahkan langsung sesuai role-nya
if (isset($_SESSION['id_pelanggan'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: admin.php");
    } else {
        header("Location: index.php");
    }
    exit();
}

// Proses form login jika tombol submit ditekan
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // 1. Cari pelanggan berdasarkan email
    $query = "SELECT * FROM pelanggan WHERE email = '$email'";
    $result = mysqli_query($conn, $query);

    // Cek apakah email ditemukan
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        
        // 2. Verifikasi password yang diketik dengan hash di database
        if (password_verify($password, $row['password'])) {
            
            // 3. Jika cocok, buat Session lengkap dengan ROLE
            $_SESSION['id_pelanggan'] = $row['id_pelanggan'];
            $_SESSION['nama_pelanggan'] = $row['nama_pelanggan'];
            $_SESSION['role'] = $row['role']; // Menyimpan role ('admin' / 'pelanggan')

            // 4. Mengarahkan halaman berdasarkan role hasil query
            if ($_SESSION['role'] == 'admin') {
                echo "<script>
                        alert('Login berhasil! Selamat datang Admin " . $row['nama_pelanggan'] . "'); 
                        window.location.href='admin.php';
                      </script>";
            } else {
                echo "<script>
                        alert('Login berhasil! Halo " . $row['nama_pelanggan'] . "'); 
                        window.location.href='index.php';
                      </script>";
            }
            exit();
        } else {
            echo "<script>alert('Password salah!');</script>";
        }
    } else {
        echo "<script>alert('Email belum terdaftar!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - Sunday's Sweet Bites</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css"> 
</head>
<body>

    <nav class="navbar">
        <div class="logo">🍪 Sunday's Sweet Bites</div>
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
                <li><a href="signup.php" class="auth-btn">Sign Up</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <section class="auth-section">
        <div class="auth-card">
            <h1>Welcome</h1>
            <p>Sign in untuk melanjutkan pemesanan kue favoritmu.</p>

            <form method="POST" action="">
                <div class="input-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="Masukkan email" required>
                </div>

                <div class="input-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Masukkan password" required>
                </div>

                <button type="submit" class="auth-btn">Sign In</button>
            </form>
        </div>
    </section>

</body>
</html>