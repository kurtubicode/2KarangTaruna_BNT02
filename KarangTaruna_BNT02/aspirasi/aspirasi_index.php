<?php
session_start();
include "../koneksi.php";

// cek login admin
if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit;
}

// Jika tombol setujui diklik
if(isset($_GET['approve_id'])){
    $id = $_GET['approve_id'];
    mysqli_query($koneksi, "UPDATE aspirasi SET status='approved' WHERE id='$id'");
    header("Location: aspirasi_index.php");
    exit;
}

// Ambil semua aspirasi
$result = mysqli_query($koneksi, "SELECT * FROM aspirasi ORDER BY tanggal DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kelola Aspirasi - Admin BNT02</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<style>
/* Sidebar, navbar, dan table sama seperti kepengurusan */
body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; }
.navbar { background: linear-gradient(90deg, #000, #dc3545); box-shadow: 0 2px 8px rgba(0,0,0,0.2); }
.navbar-brand { font-weight: 700; text-transform: uppercase; color: #fff !important; }
.sidebar { position: fixed; top: 56px; left: 0; width: 230px; height: calc(100vh - 56px); background: #121212; padding-top: 20px; }
.sidebar a { color: #bbb; padding: 12px 20px; display: flex; align-items: center; text-decoration: none; font-weight: 500; border-radius: 8px; margin: 5px 15px; transition: 0.3s; }
.sidebar a i { width: 25px; }
.sidebar a:hover, .sidebar a.active { background: #dc3545; color: #fff; }
.content { margin-left: 230px; padding: 30px; margin-top: 70px; }
.btn-sm { padding: 4px 10px; font-size: 13px; }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg fixed-top">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Admin BNT02</a>
    <div class="d-flex align-items-center">
      <a href="../logout.php" class="btn btn-danger btn-sm" onclick="return confirm('Yakin mau logout?')">
        <i class="fa-solid fa-right-from-bracket"></i> Logout
      </a>
    </div>
  </div>
</nav>

<div class="sidebar">
  <a href="../dashboard_admin.php"><i class="fa-solid fa-house"></i> Dashboard</a>
  <a href="../kepengurusan/kepengurusan_index.php"><i class="fa-solid fa-users"></i> Kepengurusan</a>
  <a href="../prestasi/prestasi_index.php"><i class="fa-solid fa-trophy"></i> Prestasi</a>
  <a href="../kreativitas/kreativitas_index.php"><i class="fa-solid fa-lightbulb"></i> Kreativitas</a>
  <a href="../kegiatan/kegiatan_index.php"><i class="fa-solid fa-calendar-days"></i> Kegiatan</a>
  <a href="aspirasi_index.php" class="active"><i class="fa-solid fa-comments"></i> Aspirasi</a>
</div>

<div class="content">
  <div class="d-flex justify-content-center mb-4">
    <h3 class="fw-bold text-center">DAFTAR ASPIRASI</h3>
  </div>

  <div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
      <thead class="table-dark">
        <tr>
          <th>No</th>
          <th>Nama</th>
          <th>Email</th>
          <th>Pesan</th>
          <th>Tanggal</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $no=1; while($row=mysqli_fetch_assoc($result)){ ?>
        <tr>
          <td><?= $no++; ?></td>
          <td><?= htmlspecialchars($row['nama']); ?></td>
          <td><?= htmlspecialchars($row['email']); ?></td>
          <td><?= htmlspecialchars($row['pesan']); ?></td>
          <td><?= date("d M Y H:i", strtotime($row['tanggal'])); ?></td>
          <td>
            <?php if($row['status']=='pending'){ ?>
              <span class="badge bg-warning text-dark">Pending</span>
            <?php } else { ?>
              <span class="badge bg-success">Approved</span>
            <?php } ?>
          </td>
          <td>
            <?php if($row['status']=='pending'){ ?>
              <a href="?approve_id=<?= $row['id']; ?>" class="btn btn-sm btn-success" onclick="return confirm('Setujui aspirasi ini?')">
                <i class="fa-solid fa-check"></i>
              </a>
            <?php } ?>
            <a href="hapus_aspirasi.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus aspirasi ini?')">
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
