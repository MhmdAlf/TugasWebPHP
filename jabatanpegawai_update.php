<?php
require 'config/database.php';
// menyimpan data kedalam variabel
$idjp        = mysqli_real_escape_string($koneksi, $_POST['idjp']);
$nip         = mysqli_real_escape_string($koneksi, $_POST['nip']);
$kodejabatan = mysqli_real_escape_string($koneksi, $_POST['kodejabatan']);
$status      = mysqli_real_escape_string($koneksi, $_POST['status']);
$periode     = mysqli_real_escape_string($koneksi, $_POST['periode']);

// query SQL untuk update data
$sql="UPDATE jabatanpegawai SET nip='$nip', kodejabatan='$kodejabatan', status='$status', periode='$periode' WHERE idjp='$idjp'";
mysqli_query($koneksi, $sql);

echo "<script type='text/javascript'>alert('Data jabatan pegawai dengan ID $idjp telah berhasil di update');document.location='index.php';</script>";
?>
