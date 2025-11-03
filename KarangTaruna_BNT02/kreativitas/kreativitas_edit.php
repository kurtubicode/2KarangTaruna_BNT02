<?php
include "../koneksi.php";

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM kreativitas WHERE id='$id'");
$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){
    $judul = $_POST['judul'];
    $karya = $_POST['karya']; // ambil input karya
    $deskripsi = $_POST['deskripsi'];
    $kategori = $_POST['kategori'];

    mysqli_query($koneksi, "UPDATE kreativitas 
                            SET judul='$judul', karya='$karya', deskripsi='$deskripsi', kategori='$kategori' 
                            WHERE id='$id'");

    echo "<script>
    alert('Ide berhasil diperbarui!');
    window.location.href='kreativitas_index.php';
    </script>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Kreativitas - Admin BNT02</title>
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
      border: none; 
      box-shadow: 0 2px 8px rgba(0,0,0,0.1); 
      border-radius: 12px; 
    }
    .card-header { padding: 10px; }
    .card-body { padding: 15px; }
    .form-label { font-size: 14px; }
    .form-control, .form-select, textarea { font-size: 14px; padding: 6px 10px; }
    .btn { font-size: 14px; padding: 6px 14px; }
  </style>
</head>
<body>
<?php include "navbar.php"; ?>
<div class="card">
  <div class="card-header bg-dark text-white text-center rounded-top-3">
    <h5 class="mb-0 fw-bold">Edit Ide Kreativitas</h5>
  </div>
  <div class="card-body">
    <form method="POST">
      <div class="mb-2">
        <label class="form-label fw-semibold">Judul</label>
        <input type="text" name="judul" class="form-control" 
               value="<?= htmlspecialchars($row['judul']); ?>" required>
      </div>
      <div class="mb-2">
        <label class="form-label fw-semibold">Karya</label>
        <input type="text" name="karya" class="form-control" 
               value="<?= htmlspecialchars($row['karya']); ?>" required>
      </div>
      <div class="mb-2">
        <label class="form-label fw-semibold">Deskripsi</label>
        <textarea name="deskripsi" class="form-control" rows="4" required><?= htmlspecialchars($row['deskripsi']); ?></textarea>
      </div>
      <div class="mb-3">
        <label class="form-label fw-semibold">Kategori</label>
        <select name="kategori" class="form-select" required>
          <option value="Puisi" <?= ($row['kategori']=='Puisi')?'selected':''; ?>>Puisi</option>
          <option value="Cerpen" <?= ($row['kategori']=='Cerpen')?'selected':''; ?>>Cerpen</option>
          <option value="Artikel" <?= ($row['kategori']=='Artikel')?'selected':''; ?>>Artikel</option>
          <option value="Lagu" <?= ($row['kategori']=='Lagu')?'selected':''; ?>>Lagu</option> <!-- kategori baru -->
        </select>
      </div>
      <div class="d-flex justify-content-between">
        <a href="kreativitas_index.php" class="btn btn-secondary">Kembali</a>
        <button type="submit" name="update" class="btn btn-warning text-white">Update</button>
      </div>
    </form>
  </div>
</div>

</body>
</html>
