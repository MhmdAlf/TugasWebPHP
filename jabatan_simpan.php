<html>
    <center>
    <font size=6>
        Informasi Data Jabatan
    </font>
    <hr width=320>
    <table>

    <?php
    require ("config/database.php");
    $kodejabatan = mysqli_real_escape_string($koneksi, $_POST['kodejabatan']);
    $namajabatan = mysqli_real_escape_string($koneksi, $_POST['namajabatan']);
    $level       = mysqli_real_escape_string($koneksi, $_POST['level']);
    $gaji        = mysqli_real_escape_string($koneksi, $_POST['gaji']);
    echo "<tr><td>Kode Jabatan<td>$kodejabatan";
    echo "<tr><td>Nama Jabatan<td>$namajabatan";
    echo "<tr><td>Level<td>$level";
    echo "<tr><td>Gaji<td>$gaji";
    echo "</table>";
    echo "<hr width=320>";
    if($kodejabatan!='')
        {
            $sql="insert into jabatan values ('$kodejabatan','$namajabatan','$level','$gaji') ";
            $hasil=mysqli_query($koneksi,$sql);
            if($hasil){
                echo "Data telah ditambahkan";
            } else {
                echo "Gagal menambahkan data: " . mysqli_error($koneksi);
            }
        }
        else
        {
            echo "Kode Jabatan Tidak Boleh Kosong";
        }
    ?>
    <br/>
    <a href="index.php">View Jabatan</a>
</html>
