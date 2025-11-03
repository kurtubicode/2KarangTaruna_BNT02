<?php
include "../koneksi.php";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // amankan ID jadi integer

    // Ambil data kegiatan (buat hapus fotonya juga)
    $result = mysqli_query($koneksi, "SELECT * FROM kegiatan WHERE id='$id'");
    $data = mysqli_fetch_assoc($result);

    if ($data) {
        $folder = "../assets/img/kegiatan/";
        $foto   = $data['foto'];

        // Hapus file foto jika ada, bukan default, dan benar-benar ada di folder
        if (!empty($foto) && $foto != "default.jpg" && file_exists($folder . $foto)) {
            unlink($folder . $foto);
        }

        // Hapus data dari database
        $delete = mysqli_query($koneksi, "DELETE FROM kegiatan WHERE id='$id'");

        if ($delete) {
            echo "<script>alert('Data berhasil dihapus!'); window.location='kegiatan_index.php';</script>";
        } else {
            echo "<script>alert('Gagal hapus data!'); window.location='kegiatan_index.php';</script>";
        }
    } else {
        echo "<script>alert('Data tidak ditemukan!'); window.location='kegiatan_index.php';</script>";
    }
} else {
    echo "<script>alert('ID tidak ditemukan!'); window.location='kegiatan_index.php';</script>";
}
