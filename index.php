<html>
    <head>
        <title>Latihan Database Dasar</title>
    </head>
    <body>
        <center>
        <font size=7>
        Tampil Data Pegawai<br>
        <hr>
        <table border=10>
        <tr bgcolor=silver>
            <td width=50><center>No
            <td width=100><center>NIP
            <td width=200><center>Nama Lengkap
            <td width=50><center>JK
            <td width=50><center>No. HP
            <td width=200><center>Proses</td>
        <?php
        require ("config/database.php"); // Memanggil file koneksi
        $sql="select * from pegawai";
        $hasil=mysqli_query($koneksi,$sql);
        $row=mysqli_fetch_row($hasil);

        $n=1;
        if($row){
        do
        {
        list($nip,$namalengkap,$jk,$tanggallahir,$alamat,$nohp)=$row;
        echo "<tr>
                <td>$n</td>
                <td>$nip</td>
                <td>$namalengkap</td>
                <td>$jk</td>
                <td>$nohp</td>
                <td align=center>
                    <a href='pegawai_view.php?nip=$nip'>View</a>
                    <a href='pegawai_edit.php?nip=$nip'>Edit</a> 
                    <a href='pegawai_hapus.php?nip=$nip' onclick=\"return confirm('Anda yakin mau menghapus data ini?')\" >Delete</a>
                </td>
             </tr>";
        $n++;

        }
        while($row=mysqli_fetch_row($hasil));
        }
        ?>
            <tr><td align="center" colspan="6"><a href="pegawai_tambah.php">Tambah Pegawai</a></td>
        </table>

        <br><br>

        <font size=7>
        Tampil Data Jabatan
        <hr>
        <table border=10>
        <tr bgcolor=silver>
            <td width=50><center>No
            <td width=100><center>Kode Jabatan
            <td width=200><center>Nama Jabatan
            <td width=50><center>Level
            <td width=100><center>Gaji
            <td width=200><center>Proses</td>
        <?php
        $sql="select * from jabatan";
        $hasil=mysqli_query($koneksi,$sql);
        $row=mysqli_fetch_row($hasil);

        $n=1;
        if($row){
        do
        {
        list($kodejabatan,$namajabatan,$level,$gaji)=$row;
        echo "<tr>
                <td>$n</td>
                <td>$kodejabatan</td>
                <td>$namajabatan</td>
                <td>$level</td>
                <td>$gaji</td>
                <td align=center>
                    <a href='jabatan_view.php?kodejabatan=$kodejabatan'>View</a>
                    <a href='jabatan_edit.php?kodejabatan=$kodejabatan'>Edit</a> 
                    <a href='jabatan_hapus.php?kodejabatan=$kodejabatan' onclick=\"return confirm('Anda yakin mau menghapus data ini?')\" >Delete</a>
                </td>
             </tr>";
        $n++;

        }
        while($row=mysqli_fetch_row($hasil));
        }
        ?>
            <tr><td align="center" colspan="6"><a href="jabatan_tambah.php">Tambah Jabatan</a></td>
        </table>

        <br><br>

        <font size=7>
        Tampil Data Jabatan Pegawai
        <hr>
        <table border=10>
        <tr bgcolor=silver>
            <td width=50><center>No
            <td width=50><center>ID
            <td width=100><center>NIP
            <td width=200><center>Nama Pegawai
            <td width=100><center>Kode Jabatan
            <td width=150><center>Nama Jabatan
            <td width=80><center>Status
            <td width=100><center>Periode
            <td width=200><center>Proses</td>
        <?php
        $sql="select jp.idjp, jp.nip, p.namalengkap, jp.kodejabatan, j.namajabatan, jp.status, jp.periode
              from jabatanpegawai jp
              left join pegawai p on jp.nip = p.nip
              left join jabatan j on jp.kodejabatan = j.kodejabatan";
        $hasil=mysqli_query($koneksi,$sql);
        $row=mysqli_fetch_row($hasil);

        $n=1;
        if($row){
        do
        {
        list($idjp,$nip,$namalengkap,$kodejabatan,$namajabatan,$status,$periode)=$row;
        $statuslabel = $status == '1' ? 'Aktif' : 'Non-Aktif';
        echo "<tr>
                <td>$n</td>
                <td>$idjp</td>
                <td>$nip</td>
                <td>$namalengkap</td>
                <td>$kodejabatan</td>
                <td>$namajabatan</td>
                <td>$statuslabel</td>
                <td>$periode</td>
                <td align=center>
                    <a href='jabatanpegawai_view.php?idjp=$idjp'>View</a>
                    <a href='jabatanpegawai_edit.php?idjp=$idjp'>Edit</a> 
                    <a href='jabatanpegawai_hapus.php?idjp=$idjp' onclick=\"return confirm('Anda yakin mau menghapus data ini?')\" >Delete</a>
                </td>
             </tr>";
        $n++;

        }
        while($row=mysqli_fetch_row($hasil));
        }
        ?>
            <tr><td align="center" colspan="9"><a href="jabatanpegawai_tambah.php">Tambah Jabatan Pegawai</a></td>
        </table>
    </body>
</html>
