<?php
session_start();
include "../koneksi.php";

// cek login
if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit;
}

// ambil data prestasi
$result = mysqli_query($koneksi, "SELECT * FROM prestasi ORDER BY id DESC");
if (!$result) {
    die("Query Error: " . mysqli_error($koneksi));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Prestasi - Admin BNT02</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f4f6f9;
    }
    .navbar {
      background: linear-gradient(90deg, #000, #dc3545);
      box-shadow: 0 2px 8px rgba(0,0,0,0.2);
    }
    .navbar-brand {
      font-weight: 700;
      text-transform: uppercase;
      color: #fff !important;
    }
    .sidebar {
      position: fixed;
      top: 56px;
      left: 0;
      width: 230px;
      height: calc(100vh - 56px);
      background: #121212;
      padding-top: 20px;
    }
    .sidebar a {
      color: #bbb;
      padding: 12px 20px;
      display: flex;
      align-items: center;
      text-decoration: none;
      font-weight: 500;
      border-radius: 8px;
      margin: 5px 15px;
      transition: 0.3s;
    }
    .sidebar a i { width: 25px; }
    .sidebar a:hover, .sidebar a.active {
      background: #dc3545;
      color: #fff;
    }
    .content {
      margin-left: 230px;
      padding: 30px;
      margin-top: 70px;
    }
  </style>
</head>
<body>

<?php include "navbar.php"; ?>
<!-- Content -->
<div class="content">
  <div class="d-flex justify-content-center mb-4">
    <h3 class="fw-bold text-center">DAFTAR PRESTASI</h3>
  </div>
  <a href="prestasi_tambah.php" class="btn btn-success mb-2">
    <i class="fa-solid fa-plus"></i> Tambah Prestasi
  </a>
  <div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
      <thead class="table-dark">
        <tr>
          <th>No</th>
          <th>Judul</th>
          <th>Juara</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        $no = 1;
        while ($row = mysqli_fetch_assoc($result)) {
          $juaraText = "Peserta";
          if ($row['juara'] == 1) $juaraText = "Juara 1";
          elseif ($row['juara'] == 2) $juaraText = "Juara 2";
          elseif ($row['juara'] == 3) $juaraText = "Juara 3";
        ?>
        <tr>
          <td><?= $no++; ?></td>
          <td><?= htmlspecialchars($row['judul']); ?></td>
          <td><span class="badge bg-secondary"><?= $juaraText; ?></span></td>
          <td>
            <a href="prestasi_edit.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-warning">
              <i class="fa-solid fa-pen"></i>
            </a>
            <a href="prestasi_hapus.php?id=<?= $row['id']; ?>" 
               onclick="return confirm('Yakin ingin menghapus?')" 
               class="btn btn-sm btn-danger">
              <i class="fa-solid fa-trash"></i>
            </a>
          </td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>
