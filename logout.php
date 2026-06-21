<?php
session_start();
session_unset();    // Hapus semua variabel session
session_destroy();  // Hancurkan session

// Arahkan kembali ke halaman sign in
header("Location: signin.php");
exit();
?>