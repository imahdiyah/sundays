<?php
session_start();
require 'koneksi.php';

if(!isset($_SESSION['id_pelanggan']) || !isset($_GET['id_pesanan'])){
    header("Location: keranjang.php");
    exit;
}

$id_pesanan = $_GET['id_pesanan'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengiriman Ready Stock - Sunday's Sweet Bites</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="shipping-box" style="max-width: 500px; margin: 50px auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); font-family: 'Poppins', sans-serif;">
        <h2 style="text-align: center; margin-bottom: 20px;"> Waktu & Alamat Penjemputan </h2>
        
        <form method="POST" action="proses-pengiriman-ready.php">
            <input type="hidden" name="id_pesanan" value="<?php echo $id_pesanan; ?>">
            
            <div style="margin-bottom: 15px;">
                <label style="display:block; margin-bottom:5px; font-size:14px;">Metode Pengambilan:</label>
                <select name="metode_pengambilan" id="metode_pengambilan" style="width:100%; padding:10px; border-radius:6px; border:1px solid #ddd;" onchange="aturTampilanAlamat()" required>
                    <option value="Pickup">Pickup</option>
                    <option value="Delivery">Delivery</option>
                </select>
            </div>

            <div style="margin-bottom: 15px; display: none;" id="box-alamat">
                <label style="display:block; margin-bottom:5px; font-size:14px;">Alamat / Catatan Lokasi:</label>
                <textarea name="alamat_kirim" id="alamat_kirim" rows="2" style="width:100%; padding:10px; border-radius:6px; border:1px solid #ddd; font-family:'Poppins';" placeholder="Masukkan alamat pengiriman lengkap..."></textarea>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display:block; margin-bottom:5px; font-size:14px;">Pilih Jam Penjemputan / Pengantaran:</label>
                <input type="time" name="jam_kirim" style="width:100%; padding:10px; border-radius:6px; border:1px solid #ddd;" required>
            </div>

            <button type="submit" style="width:100%; background:#d97706; color:white; border:none; padding:12px; border-radius:6px; font-weight:600; cursor:pointer;">Lanjut ke Pembayaran ➔</button>
        </form>
    </div>

    <script>
    function aturTampilanAlamat() {
        var metode = document.getElementById("metode_pengambilan").value;
        var boxAlamat = document.getElementById("box-alamat");
        var inputAlamat = document.getElementById("alamat_kirim");

        // Jika user memilih Delivery, munculkan input alamat dan wajibkan diisi
        if (metode === "Delivery") {
            boxAlamat.style.display = "block";
            inputAlamat.setAttribute("required", "required");
        } else {
            // Jika memilih Pickup, sembunyikan alamat dan hapus required-nya biar ga error pas submit
            boxAlamat.style.display = "none";
            inputAlamat.removeAttribute("required");
            inputAlamat.value = ""; // Bersihkan text di dalamnya
        }
    }

    // Jalankan fungsi sekali saat halaman pertama kali dibuka untuk memastikan sinkronisasi awal
    window.onload = aturTampilanAlamat;
    </script>

</body>
</html>