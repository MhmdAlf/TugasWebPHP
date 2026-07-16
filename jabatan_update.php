<?php
require 'config/database.php';
// menyimpan data kedalam variabel
$kodejabatanawal = mysqli_real_escape_string($koneksi, $_POST['kodejabatanawal']);
$kodejabatan      = mysqli_real_escape_string($koneksi, $_POST['kodejabatan']);
$namajabatan      = mysqli_real_escape_string($koneksi, $_POST['namajabatan']);
$level            = mysqli_real_escape_string($koneksi, $_POST['level']);
$gaji             = mysqli_real_escape_string($koneksi, $_POST['gaji']);

// query SQL untuk update data
$sql="UPDATE jabatan SET kodejabatan='$kodejabatan', namajabatan='$namajabatan', level='$level', gaji='$gaji' WHERE kodejabatan='$kodejabatanawal'";
mysqli_query($koneksi, $sql);

echo "<script type='text/javascript'>alert('Data jabatan $kodejabatan atas nama $namajabatan telah berhasil di update');document.location='index.php';</script>";
?>
