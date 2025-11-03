<?php
include "../koneksi.php";
$id = intval($_GET['id']);
$row = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM kepengurusan WHERE id='$id'"));

if (isset($_POST['update'])) {
  $nama = $_POST['nama'];
  $jabatan = $_POST['jabatan'];

  // Cek upload foto baru
  if (!empty($_FILES['foto']['name'])) {
    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];

    // path file lama
    $oldFile = "../assets/img/team/" . $row['foto'];

    // hapus file lama jika ada dan bukan default
    if (!empty($row['foto']) && file_exists($oldFile) && $row['foto'] != "default.jpg") {
      unlink($oldFile);
    }

    // pindahkan file baru
    move_uploaded_file($tmp, "../assets/img/team/" . $foto);

    // update dengan foto baru
    mysqli_query($koneksi, "UPDATE kepengurusan SET nama='$nama', jabatan='$jabatan', foto='$foto' WHERE id='$id'");
  } else {
    // update tanpa ganti foto
    mysqli_query($koneksi, "UPDATE kepengurusan SET nama='$nama', jabatan='$jabatan' WHERE id='$id'");
  }

  header("Location: kepengurusan_index.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Kepengurusan - Edit Kepengurusan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
      display: flex;
      /* aktifkan flexbox */
      justify-content: center;
      /* center horizontal */
      align-items: center;
      /* center vertical */
      min-height: 100vh;
      /* full tinggi layar */
      margin: 0;
    }

    .card {
      max-width: 420px;
      /* lebih ramping dari 500px */
      width: 100%;
      border: none;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
      border-radius: 12px;
    }

    body {
      background-color: #f8f9fa;
    }

    .card {
      max-width: 500px;
      margin: auto;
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

    .preview-img {
      border-radius: 8px;
      margin-bottom: 10px;
    }
  </style>
</head>

<body>
<?php include "navbar.php"; ?>
  <div class="container py-4">
    <div class="card">
      <div class="card-header bg-dark text-white text-center rounded-top-3">
        <h5 class="mb-0 fw-bold">EDIT ANGGOTA</h5>
      </div>
      <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
          <div class="mb-2">
            <label class="form-label fw-semibold">Nama</label>
            <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($row['nama']); ?>" required>
          </div>
          <div class="mb-2">
            <label class="form-label fw-semibold">Jabatan</label>
            <select name="jabatan" class="form-select" required>
              <option value="Ketua" <?= ($row['jabatan'] == 'Ketua') ? 'selected' : '' ?>>Ketua</option>
              <option value="Wakil Ketua" <?= ($row['jabatan'] == 'Wakil Ketua') ? 'selected' : '' ?>>Wakil Ketua</option>
              <option value="Sekretaris" <?= ($row['jabatan'] == 'Sekretaris') ? 'selected' : '' ?>>Sekretaris 1</option>
              <option value="Sekretaris" <?= ($row['jabatan'] == 'Sekretaris') ? 'selected' : '' ?>>Sekretaris 2</option>
              <option value="Bendahara" <?= ($row['jabatan'] == 'Bendahara') ? 'selected' : '' ?>>Bendahara 1</option>
              <option value="Bendahara" <?= ($row['jabatan'] == 'Bendahara') ? 'selected' : '' ?>>Bendahara 2</option>
              <option value="Bidang Keagamaan" <?= ($row['jabatan'] == 'Keagamaan') ? 'selected' : '' ?>>Bidang Keagamaan</option>
              <option value="Bidang Keorganisasian & Kaderisasi" <?= ($row['jabatan'] == 'Keorganisasian & Kaderisasi') ? 'selected' : '' ?>>Bidang Keorganisasian & Kaderisasi</option>
              <option value="Bidang Sosial" <?= ($row['jabatan'] == 'Sosial') ? 'selected' : '' ?>>Bidang Sosial</option>
              <option value="Bidang Kominfo" <?= ($row['jabatan'] == 'Kominfo') ? 'selected' : '' ?>>Bidang Kominfo</option>
              <option value="Bidang Seni & Budaya" <?= ($row['jabatan'] == 'Seni & Budaya') ? 'selected' : '' ?>>Bidang Seni & Budaya</option>
              <option value="Bidang Olahraga" <?= ($row['jabatan'] == 'Olahraga') ? 'selected' : '' ?>>Bidang Olahraga</option>
              <option value="Bidang Ekonomi" <?= ($row['jabatan'] == 'Ekonomi') ? 'selected' : '' ?>>Bidang Ekonomi</option>
              <option value="Bidang Pemberdayaan Perempuan" <?= ($row['jabatan'] == 'Pemberdayaan Perempuan') ? 'selected' : '' ?>>Bidang Pemberdayaan Perempuan</option>
              <option value="Anggota" <?= ($row['jabatan'] == 'Anggota') ? 'selected' : '' ?>>Anggota</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Foto Saat Ini</label><br>
            <img src="../assets/img/team/<?= $row['foto']; ?>" width="100" class="preview-img">
            <input type="file" name="foto" class="form-control mt-2">
            <small class="text-muted">Kosongkan jika tidak ingin mengganti</small>
          </div>
          <div class="d-flex justify-content-between">
            <a href="kepengurusan_index.php" class="btn btn-secondary">Kembali</a>
            <button type="submit" name="update" class="btn btn-warning text-white">Update</button>
          </div>
        </form>
      </div>
    </div>
  </div>

</body>

</html>