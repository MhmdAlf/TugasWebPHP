<?php
include 'config/database.php';

// menyimpan data id kedalam variabel
$idjp = mysqli_real_escape_string($koneksi, $_GET['idjp']);

// query SQL untuk delete data
$query="DELETE from jabatanpegawai where idjp='$idjp'";
mysqli_query($koneksi, $query);

// mengalihkan ke halaman tabel
header("location:index.php");
?>
