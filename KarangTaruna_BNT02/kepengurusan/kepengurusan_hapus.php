<?php
include "../koneksi.php";
$id = intval($_GET['id']);

// ambil data foto terlebih dahulu
$query = mysqli_query($koneksi, "SELECT foto FROM kepengurusan WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

if ($data && !empty($data['foto'])) {
    $filePath = "../assets/img/team/" . $data['foto']; // sesuaikan dengan folder tempat foto disimpan
    if (file_exists($filePath)) {
        unlink($filePath); // hapus file foto
    }
}

// hapus data dari database
mysqli_query($koneksi,"DELETE FROM kepengurusan WHERE id='$id'");

// redirect ke halaman index
header("Location: kepengurusan_index.php");
exit;
