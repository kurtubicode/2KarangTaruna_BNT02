<?php
include "../koneksi.php";

if (isset($_POST['submit'])) {
  $judul = $_POST['judul'];
  $karya = $_POST['karya']; // ambil input karya
  $deskripsi = $_POST['deskripsi'];
  $kategori = $_POST['kategori'];

  mysqli_query($koneksi, "INSERT INTO kreativitas (judul, karya, deskripsi, kategori) 
                            VALUES ('$judul','$karya','$deskripsi','$kategori')");

  echo "<script>
    alert('Ide kreativitas berhasil ditambahkan!');
    window.location.href='kreativitas_index.php';
    </script>";
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Kreativitas - Tambah Kreativitas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
    }

    .card {
      max-width: 450px;
      margin: auto;
    }

    .card-header {
      padding: 10px;
    }

    .card-body {
      padding: 15px;
    }

    .form-label {
      font-size: 14px;
    }

    .form-control,
    .form-select,
    textarea {
      font-size: 14px;
      padding: 6px 10px;
    }

    .btn {
      font-size: 14px;
      padding: 6px 14px;
    }
  </style>
</head>

<body>
  <?php include "navbar.php"; ?>
  <div class="container py-4">
    <div class="card shadow-sm border-0 rounded-3">
      <div class="card-header bg-dark text-white text-center rounded-top-3">
        <h5 class="mb-0">TAMBAH IDE KREATIVITAS</h5>
      </div>
      <div class="card-body">
        <form method="POST">
          <div class="mb-2">
            <label class="form-label fw-semibold">Judul</label>
            <input type="text" name="judul" class="form-control" required>
          </div>
          <div class="mb-2">
            <label class="form-label fw-semibold">Karya</label>
            <input type="text" name="karya" class="form-control" required>
          </div>
          <div class="mb-2">
            <label class="form-label fw-semibold">Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="4" required></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Kategori</label>
            <select name="kategori" class="form-select" required>
              <option value="">-- Pilih Kategori --</option>
              <option value="Puisi">Puisi</option>
              <option value="Cerpen">Cerpen</option>
              <option value="Artikel">Artikel</option>
              <option value="Lagu">Lagu</option> <!-- kategori baru -->
            </select>
          </div>
          <div class="d-flex justify-content-between">
            <a href="kreativitas_index.php" class="btn btn-secondary">Kembali</a>
            <button type="submit" name="submit" class="btn btn-success">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>