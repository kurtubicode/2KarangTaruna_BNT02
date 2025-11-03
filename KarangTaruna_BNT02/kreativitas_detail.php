<?php
include "koneksi.php";

// Ambil ID dari URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Ambil data dari database
$result = mysqli_query($koneksi, "SELECT * FROM kreativitas WHERE id=$id");
$karya = mysqli_fetch_assoc($result);

if(!$karya){
    echo "Karya tidak ditemukan.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($karya['judul']) ?> - Kreativitas</title>
    <link href="css/styles.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2><?= htmlspecialchars($karya['judul']) ?></h2>
        <h6 class="text-muted">Kategori: <?= htmlspecialchars($karya['kategori']) ?> | Karya: <?= htmlspecialchars($karya['karya']) ?> | <?= date("d M Y", strtotime($karya['tanggal'])) ?></h6>
        <hr>
        <p><?= nl2br(htmlspecialchars($karya['deskripsi'])) ?></p>
        <a href="index.php#kreativitas" class="btn btn-secondary mt-3">Kembali</a>
    </div>
</body>
</html>
