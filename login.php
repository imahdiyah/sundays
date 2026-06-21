<?php

session_start();

include 'koneksi.php';

$email = $_POST['email'];
$password = $_POST['password'];

$sql = mysqli_query(
$conn,
"SELECT * FROM Pelanggan
WHERE email='$email'"
);

$data = mysqli_fetch_assoc($sql);

if($data){

if(
password_verify(
$password,
$data['password']
)
){

$_SESSION['id_pelanggan']
=
$data['id_pelanggan'];

$_SESSION['nama_pelanggan']
=
$data['nama_pelanggan'];

header("Location:index.php");

}else{

echo "Password Salah";

}

}else{

echo "Email Tidak Ditemukan";

}

?>