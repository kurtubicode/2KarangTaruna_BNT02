<?php
include "../koneksi.php";

if (isset($_POST['submit'])) {
  $nama = $_POST['nama'];
  $jabatan = $_POST['jabatan'];

  // Upload foto
  $foto = $_FILES['foto']['name'];
  $tmp = $_FILES['foto']['tmp_name'];
  move_uploaded_file($tmp, "../assets/img/team/" . $foto);

  mysqli_query($koneksi, "INSERT INTO kepengurusan (nama,jabatan,foto) VALUES ('$nama','$jabatan','$foto')");
  header("Location: kepengurusan_index.php");
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Kepengurusan -Tambah Kepengurusan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
      display: flex;
      justify-content: center;
      /* center horizontal */
      align-items: center;
      /* center vertical */
      min-height: 100vh;
      /* full tinggi layar */
      margin: 0;
    }

    body {
      background-color: #f8f9fa;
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
  <div class="container py-4">
    <div class="card shadow-sm border-0 rounded-3">
      <div class="card-header bg-dark text-white text-center rounded-top-3">
        <h5 class="mb-0">TAMBAH ANGGOTA</h5>
      </div>
      <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
          <div class="mb-2">
            <label class="form-label fw-semibold">Nama</label>
            <input type="text" name="nama" class="form-control" required>
          </div>
          <div class="mb-2">
            <label class="form-label fw-semibold">Jabatan</label>
            <select name="jabatan" class="form-select" required>
              <option value="" disabled selected>Pilih Jabatan</option>
              <option value="Ketua">Ketua</option>
              <option value="Wakil Ketua">Wakil Ketua</option>
              <option value="Sekretaris 1">Sekretaris 1</option>
              <option value="Sekretaris 2">Sekretaris 2</option>
              <option value="Bendahara 1">Bendahara 1</option>
              <option value="Bendahara 2">Bendahara 2</option>
              <option value="Bidang Keagamaan">Bidang Keagamaan</option>
              <option value="Bidang Keorganisasian & Kaderisasi">Bidang Keorganisasian & Kaderisasi</option>
              <option value="Bidang Sosial">Bidang Sosial</option>
              <option value="Bidang Kominfo">Bidang Kominfo</option>
              <option value="Bidang Seni & Budaya">Bidang Seni & Budaya</option>
              <option value="Bidang Olahraga">Bidang Olahraga</option>
              <option value="Bidang Ekonomi">Bidang Ekonomi</option>
              <option value="Bidang Pemberdayaan Perempuan">Bidang Pemberdayaan Perempuan</option>
              <option value="Anggota">Anggota</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Foto</label>
            <input type="file" name="foto" class="form-control" required>
          </div>
          <div class="d-flex justify-content-between">
            <a href="kepengurusan_index.php" class="btn btn-secondary">Kembali</a>
            <button type="submit" name="submit" class="btn btn-success">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>