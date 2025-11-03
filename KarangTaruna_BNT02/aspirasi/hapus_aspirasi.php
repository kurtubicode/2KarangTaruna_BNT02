<?php
include "../koneksi.php";

$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM aspirasi WHERE id='$id'");

echo "<script>
alert('Aspirasi berhasil dihapus!');
window.location.href='aspirasi_index.php';
</script>";
?>
