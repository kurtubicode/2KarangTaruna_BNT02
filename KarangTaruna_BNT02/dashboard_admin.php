<?php
session_start();
include "koneksi.php";

// Ambil jumlah aspirasi yang pending
$resultAspirasi = mysqli_query($koneksi, "SELECT COUNT(*) AS total_pending FROM aspirasi WHERE status='pending'");
$aspirasi = mysqli_fetch_assoc($resultAspirasi);
$total_pending = $aspirasi['total_pending'];

// Bisa juga ambil jumlah kepengurusan, prestasi, kegiatan, dll jika mau
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin - Karang Taruna BNT02</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; }
    .navbar { background: linear-gradient(90deg, #000, #dc3545); box-shadow: 0 2px 8px rgba(0,0,0,0.2); }
    .navbar-brand { font-weight: 700; text-transform: uppercase; color: #fff !important; }
    .sidebar { position: fixed; top: 56px; left: 0; width: 230px; height: calc(100vh - 56px); background: #121212; padding-top: 20px; }
    .sidebar a { color: #bbb; padding: 12px 20px; display: flex; align-items: center; text-decoration: none; font-weight: 500; border-radius: 8px; margin: 5px 15px; transition: 0.3s; }
    .sidebar a i { width: 25px; }
    .sidebar a:hover, .sidebar a.active { background: #dc3545; color: #fff; }
    .content { margin-left: 230px; padding: 30px; margin-top: 70px; }
    .card { border: none; border-radius: 16px; padding: 25px; background: #fff; box-shadow: 0 4px 20px rgba(0,0,0,0.08); text-align: center; }
    .card i { font-size: 40px; margin-bottom: 15px; }
    .badge-pending { background: #ffc107; color: #000; padding: 5px 10px; border-radius: 12px; font-size: 14px; }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg fixed-top">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Admin BNT02</a>
    <div class="d-flex align-items-center">
      <a href="logout.php" class="btn btn-danger btn-sm" onclick="return confirm('Yakin mau logout?')">
        <i class="fa-solid fa-right-from-bracket"></i> Logout
      </a>
    </div>
  </div>
</nav>

<!-- Sidebar -->
<div class="sidebar">
  <a href="dashboard_admin.php" class="active"><i class="fa-solid fa-house"></i> Dashboard</a>
  <a href="kepengurusan/kepengurusan_index.php"><i class="fa-solid fa-users"></i> Kepengurusan</a>
  <a href="prestasi/prestasi_index.php"><i class="fa-solid fa-trophy"></i> Prestasi</a>
  <a href="kreativitas/kreativitas_index.php"><i class="fa-solid fa-lightbulb"></i> Kreativitas</a>
  <a href="kegiatan/kegiatan_index.php"><i class="fa-solid fa-calendar-days"></i> Kegiatan</a>
  <a href="aspirasi/aspirasi_index.php"><i class="fa-solid fa-comments"></i> Aspirasi</a>
</div>

<!-- Content -->
<div class="content">
  <h2 class="mb-4">Dashboard Admin</h2>
  <div class="row g-4">
    <div class="col-md-3">
      <div class="card">
        <i class="fa-solid fa-users text-danger"></i>
        <h5>Kepengurusan</h5>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card">
        <i class="fa-solid fa-trophy text-warning"></i>
        <h5>Prestasi</h5>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card">
        <i class="fa-solid fa-lightbulb text-primary"></i>
        <h5>Kreativitas</h5>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card">
        <i class="fa-solid fa-calendar-days text-success"></i>
        <h5>Kegiatan</h5>
      </div>
    </div>
    <div class="col-md-3 mt-3">
      <div class="card">
        <i class="fa-solid fa-comments text-info"></i>
        <h5>Aspirasi</h5>
        <?php if($total_pending > 0){ ?>
          <span class="badge-pending"><?= $total_pending ?> Pending</span>
        <?php } else { ?>
          <span class="badge bg-success">Semua Approved</span>
        <?php } ?>
      </div>
    </div>
  </div>
</div>

</body>
</html>
