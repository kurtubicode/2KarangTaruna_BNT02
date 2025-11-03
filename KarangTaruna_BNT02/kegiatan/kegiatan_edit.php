<?php
include "../koneksi.php";

// Ambil data lama
$id = $_GET['id'];
$result = mysqli_query($koneksi, "SELECT * FROM kegiatan WHERE id='$id'");
$data = mysqli_fetch_assoc($result);

if (!$data) {
  echo "<script>alert('Data tidak ditemukan!'); window.location='kegiatan_index.php';</script>";
  exit;
}

// Proses update
if (isset($_POST['update'])) {
  $judul   = $_POST['judul'];
  $tanggal = $_POST['tanggal'];

  // Cek apakah ada upload foto baru
  if ($_FILES['foto']['name'] != "") {
    $fotoBaru = date('YmdHis') . "_" . $_FILES['foto']['name'];
    $tmp      = $_FILES['foto']['tmp_name'];
    $folder   = "../assets/img/kegiatan/";

    // Hapus foto lama
    if ($data['foto'] != "" && file_exists($folder . $data['foto'])) {
      unlink($folder . $data['foto']);
    }

    // Upload foto baru
    if (move_uploaded_file($tmp, $folder . $fotoBaru)) {
      $query = "UPDATE kegiatan SET 
                        judul='$judul', 
                        tanggal='$tanggal',
                        foto='$fotoBaru'
                      WHERE id='$id'";
    }
  } else {
    // Jika tidak upload foto baru
    $query = "UPDATE kegiatan SET 
                    judul='$judul',
                    tanggal='$tanggal'
                  WHERE id='$id'";
  }

  $exec = mysqli_query($koneksi, $query);

  if ($exec) {
    echo "<script>alert('Data berhasil diupdate!'); window.location='kegiatan_index.php';</script>";
  } else {
    echo "<script>alert('Gagal update data!');</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Kegiatan - Edit Kegiatan</title>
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

    img {
      width: 120px;
      margin: 10px 0;
      border-radius: 8px;
    }
  </style>
</head>

<body>
  <?php include "navbar.php"; ?>
  <div class="container py-4">
    <div class="card shadow-sm border-0 rounded-3">
      <div class="card-header bg-dark text-white text-center rounded-top-3">
        <h5 class="mb-0">EDIT KEGIATAN</h5>
      </div>
      <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
          <div class="mb-2">
            <label class="form-label fw-semibold">Judul Kegiatan</label>
            <input type="text" name="judul" class="form-control" value="<?= $data['judul']; ?>" required>
          </div>

          <div class="mb-2">
            <label class="form-label fw-semibold">Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="<?= $data['tanggal']; ?>" required>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Foto Saat Ini</label><br>
            <img src="../assets/img/kegiatan/<?= $data['foto']; ?>" alt="Foto Lama"><br>
            <label class="form-label fw-semibold">Ganti Foto (opsional)</label>
            <input type="file" name="foto" class="form-control" accept="image/*">
          </div>

          <div class="d-flex justify-content-between">
            <a href="kegiatan_index.php" class="btn btn-secondary">Kembali</a>
            <button type="submit" name="update" class="btn btn-success">Update</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>