<html>
    <center>
    <font size=6>
        Informasi Data Jabatan Pegawai
    </font>
    <hr width=320>
    <table>

    <?php
    require ("config/database.php");
    $nip         = mysqli_real_escape_string($koneksi, $_POST['nip']);
    $kodejabatan = mysqli_real_escape_string($koneksi, $_POST['kodejabatan']);
    $status      = mysqli_real_escape_string($koneksi, $_POST['status']);
    $periode     = mysqli_real_escape_string($koneksi, $_POST['periode']);
    echo "<tr><td>NIP<td>$nip";
    echo "<tr><td>Kode Jabatan<td>$kodejabatan";
    echo "<tr><td>Status<td>$status";
    echo "<tr><td>Periode<td>$periode";
    echo "</table>";
    echo "<hr width=320>";
    if($nip!='' && $kodejabatan!='')
        {
            $sql="insert into jabatanpegawai (nip, kodejabatan, status, periode) values ('$nip','$kodejabatan','$status','$periode') ";
            $hasil=mysqli_query($koneksi,$sql);
            if($hasil){
                echo "Data telah ditambahkan";
            } else {
                echo "Gagal menambahkan data: " . mysqli_error($koneksi);
            }
        }
        else
        {
            echo "NIP dan Kode Jabatan Tidak Boleh Kosong";
        }
    ?>
    <br/>
    <a href="index.php">View Jabatan Pegawai</a>
</html>
