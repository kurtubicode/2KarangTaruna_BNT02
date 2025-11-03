<?php
include "../koneksi.php";

$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM kreativitas WHERE id='$id'");

echo "<script>
alert('Ide berhasil dihapus!');
window.location.href='kreativitas_index.php';
</script>";
?>
