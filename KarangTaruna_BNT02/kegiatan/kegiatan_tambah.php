<?php
include "../koneksi.php";

if (isset($_POST['simpan'])) {
  $judul   = $_POST['judul'];
  $tanggal = $_POST['tanggal'];

  // Upload Foto
  $foto = $_FILES['foto']['name'];
  $tmp  = $_FILES['foto']['tmp_name'];
  $folder = "../assets/img/kegiatan/";

  if ($foto != "") {
    $fotobaru = date('YmdHis') . "_" . $foto; // nama unik
    $path = $folder . $fotobaru;

    if (move_uploaded_file($tmp, $path)) {
      $query = "INSERT INTO kegiatan (judul, tanggal, foto) VALUES ('$judul','$tanggal','$fotobaru')";
      $exec = mysqli_query($koneksi, $query);

      if ($exec) {
        echo "<script>alert('Kegiatan berhasil ditambahkan!'); window.location='kegiatan_index.php';</script>";
      } else {
        echo "<script>alert('Gagal tambah data!');</script>";
      }
    } else {
      echo "<script>alert('Gagal upload foto!');</script>";
    }
  } else {
    echo "<script>alert('Foto wajib diupload!');</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Kegiatan - Tambah Kegiatan</title>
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
      max-width: 500px;
      width: 100%;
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
    .form-select {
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
        <h5 class="mb-0">TAMBAH KEGIATAN</h5>
      </div>
      <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
          <div class="mb-2">
            <label class="form-label fw-semibold">Judul Kegiatan</label>
            <input type="text" name="judul" class="form-control" required>
          </div>
          <div class="mb-2">
            <label class="form-label fw-semibold">Tanggal</label>
            <input type="date" name="tanggal" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Foto</label>
            <input type="file" name="foto" class="form-control" accept="image/*" required>
          </div>
          <div class="d-flex justify-content-between">
            <a href="kegiatan_index.php" class="btn btn-secondary">Kembali</a>
            <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>