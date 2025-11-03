<?php
include "../koneksi.php";

// jumlah data per halaman
$limit = 5;

// halaman aktif (default = 1)
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

// hitung offset
$offset = ($page - 1) * $limit;

// ambil keyword pencarian
$keyword = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, $_GET['search']) : "";

// ambil total data
if ($keyword != "") {
  $total_data = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM kepengurusan 
    WHERE nama LIKE '%$keyword%' OR jabatan LIKE '%$keyword%'"));
} else {
  $total_data = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM kepengurusan"));
}

$total_pages = ceil($total_data / $limit);

// ambil data sesuai halaman (urut A-Z berdasarkan nama)
if ($keyword != "") {
  $result = mysqli_query($koneksi, "SELECT * FROM kepengurusan 
    WHERE nama LIKE '%$keyword%' OR jabatan LIKE '%$keyword%' 
    ORDER BY nama ASC 
    LIMIT $limit OFFSET $offset");
} else {
  $result = mysqli_query($koneksi, "SELECT * FROM kepengurusan 
    ORDER BY nama ASC 
    LIMIT $limit OFFSET $offset");
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Kepengurusan - Admin BNT02</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f4f6f9;
    }

    .navbar {
      background: linear-gradient(90deg, #000, #dc3545);
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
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

    .sidebar a i {
      width: 25px;
    }

    .sidebar a:hover,
    .sidebar a.active {
      background: #dc3545;
      color: #fff;
    }

    .content {
      margin-left: 230px;
      padding: 30px;
      margin-top: 70px;
    }

    .table img {
      border-radius: 8px;
    }
  </style>
</head>

<body>
  <style>
    .pagination .page-item.active .page-link {
      background-color: #6c757d;
      /* abu-abu Bootstrap secondary */
      border-color: #6c757d;
      color: #fff;
    }
  </style>

  <!-- Navbar -->
<?php include "navbar.php"; ?>

  <!-- Content -->
  <div class="content">
    <div class="d-flex justify-content-center mb-4">
      <h3 class="fw-bold text-center">DAFTAR KEPENGURUSAN</h3>
    </div>

    <!-- Tombol + Form Pencarian -->
    <div class="d-flex justify-content-between mb-3">
      <a href="kepengurusan_tambah.php" class="btn btn-success">
        <i class="fa-solid fa-plus"></i> Tambah Anggota
      </a>
      <form method="get" class="d-flex">
        <input type="text" name="search" class="form-control me-2" placeholder="Cari nama/jabatan..." value="<?= htmlspecialchars($keyword); ?>">
        <button type="submit" class="btn btn-secondary">
          <i class="fa fa-search"></i>
        </button>
      </form>
    </div>

    <div class="table-responsive">
      <table class="table table-striped table-hover align-middle">
        <thead class="table-dark">
          <tr>
            <th>No</th>
            <th>Foto</th>
            <th>Nama</th>
            <th>Jabatan</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $no = $offset + 1;
          while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
              <td><?= $no++; ?></td>
              <td><img src="../assets/img/team/<?= $row['foto']; ?>" width="70"></td>
              <td><?= htmlspecialchars($row['nama']); ?></td>
              <td><span class="badge bg-secondary"><?= htmlspecialchars($row['jabatan']); ?></span></td>
              <td>
                <a href="kepengurusan_edit.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-warning">
                  <i class="fa-solid fa-pen"></i>
                </a>
                <a href="kepengurusan_hapus.php?id=<?= $row['id']; ?>" onclick="return confirm('Yakin hapus?')" class="btn btn-sm btn-danger">
                  <i class="fa-solid fa-trash"></i>
                </a>
              </td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <nav>
      <ul class="pagination pagination-secondary justify-content-end">
        <?php if ($page > 1): ?>
          <li class="page-item">
            <a class="page-link" href="?page=<?= $page - 1; ?>&search=<?= urlencode($keyword); ?>">« Prev</a>
          </li>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
          <li class="page-item <?= ($i == $page) ? 'active' : ''; ?>">
            <a class="page-link" href="?page=<?= $i; ?>&search=<?= urlencode($keyword); ?>"><?= $i; ?></a>
          </li>
        <?php endfor; ?>

        <?php if ($page < $total_pages): ?>
          <li class="page-item">
            <a class="page-link" href="?page=<?= $page + 1; ?>&search=<?= urlencode($keyword); ?>">Next »</a>
          </li>
        <?php endif; ?>
      </ul>
    </nav>
  </div>

</body>

</html>