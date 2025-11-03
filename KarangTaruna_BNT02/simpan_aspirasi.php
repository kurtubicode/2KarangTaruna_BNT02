<?php
include "koneksi.php";

$nama = $_POST['nama'];
$email = $_POST['email'];
$pesan = $_POST['pesan'];
$tanggal = date("Y-m-d H:i:s"); // menambahkan tanggal

$query = "INSERT INTO aspirasi (nama, email, pesan, tanggal) VALUES ('$nama', '$email', '$pesan', '$tanggal')";

if(mysqli_query($koneksi, $query)){
    echo "<script>
        alert('Aspirasi berhasil dikirim!');
        window.location.href='index.php#aspirasi';
    </script>";
} else {
    echo "Error: " . mysqli_error($koneksi);
}
?>
