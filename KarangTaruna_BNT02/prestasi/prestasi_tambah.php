<?php
include "../koneksi.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $judul = $_POST['judul'];
  $juara = $_POST['juara'];

  $query = "INSERT INTO prestasi (judul, juara) VALUES ('$judul', '$juara')";
  $result = mysqli_query($koneksi, $query);

  if ($result) {
    echo "<script>alert('Prestasi berhasil ditambahkan!'); window.location='prestasi_index.php';</script>";
  } else {
    echo "Error: " . mysqli_error($koneksi);
  }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Prestasi - Tambah Prestasi</title>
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
  <div class="card-body">
    <form method="POST">
      <div class="container py-4">
        <div class="card shadow-sm border-0 rounded-3" style="max-width:380px;">
          <div class="card-header bg-dark text-white text-center rounded-top-3">
            <h5 class="mb-0">TAMBAH PRESTASI</h5>
          </div>
          <div class="card-body">
            <form method="POST">
              <div class="mb-2">
                <label class="form-label fw-semibold">Judul Prestasi</label>
                <input type="text" name="judul" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold">Juara</label>
                <select name="juara" class="form-select">
                  <option value="">Peserta</option>
                  <option value="1">Juara 1</option>
                  <option value="2">Juara 2</option>
                  <option value="3">Juara 3</option>
                </select>
              </div>
              <div class="d-flex justify-content-between">
                <a href="prestasi_index.php" class="btn btn-secondary">Kembali</a>
                <button type="submit" name="submit" class="btn btn-success">Simpan</button>
              </div>
            </form>
          </div>
        </div>
      </div>


      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>