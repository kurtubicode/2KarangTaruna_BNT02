<?php
include "../koneksi.php";

// Ambil ID prestasi
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
  die("ID tidak valid.");
}

// Ambil data prestasi dari database
$query = mysqli_query($koneksi, "SELECT * FROM prestasi WHERE id='$id'");
if (mysqli_num_rows($query) == 0) {
  die("Prestasi tidak ditemukan.");
}
$row = mysqli_fetch_assoc($query);

// Proses update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $judul = mysqli_real_escape_string($koneksi, trim($_POST['judul']));
  $juara = intval($_POST['juara']); // pastikan angka

  if ($judul == "") {
    $error = "Judul tidak boleh kosong!";
  } else {
    $update = mysqli_query($koneksi, "UPDATE prestasi SET judul='$judul', juara='$juara' WHERE id='$id'");
    if ($update) {
      echo "<script>alert('Prestasi berhasil diperbarui!'); window.location='prestasi_index.php';</script>";
      exit;
    } else {
      $error = "Gagal memperbarui data: " . mysqli_error($koneksi);
    }
  }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Prestasi - Edit Prestasi</title>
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
      max-width: 420px;
      width: 100%;
      border: none;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
      border-radius: 12px;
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
  <div class="card">
    <div class="card-header bg-dark text-white text-center rounded-top-3">
      <h5 class="mb-0 fw-bold">Edit Prestasi</h5>
    </div>
    <div class="card-body">
      <?php if (isset($error)) echo "<div class='alert alert-danger py-2'>" . $error . "</div>"; ?>
      <form method="POST">
        <div class="mb-2">
          <label class="form-label fw-semibold">Judul Prestasi</label>
          <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($row['judul']) ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label fw-semibold">Juara</label>
          <select name="juara" class="form-select">
            <option value="" <?= ($row['juara'] == 0) ? 'selected' : '' ?>>Peserta</option>
            <option value="1" <?= ($row['juara'] == 1) ? 'selected' : '' ?>>Juara 1</option>
            <option value="2" <?= ($row['juara'] == 2) ? 'selected' : '' ?>>Juara 2</option>
            <option value="3" <?= ($row['juara'] == 3) ? 'selected' : '' ?>>Juara 3</option>
          </select>
        </div>
        <div class="d-flex justify-content-between">
          <a href="prestasi_index.php" class="btn btn-secondary">Kembali</a>
          <button type="submit" class="btn btn-warning text-white">Update</button>
        </div>
      </form>
    </div>
  </div>

</body>

</html>