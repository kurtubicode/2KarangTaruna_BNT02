<?php
include "../koneksi.php";
$id = intval($_GET['id']);
mysqli_query($koneksi, "DELETE FROM prestasi WHERE id='$id'");
header("Location: prestasi_index.php");
