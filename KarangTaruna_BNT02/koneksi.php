<?php
$host = "localhost";
$user = "root"; // default user XAMPP/Laragon
$pass = "";     // default password kosong
$db   = "bnt02";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
