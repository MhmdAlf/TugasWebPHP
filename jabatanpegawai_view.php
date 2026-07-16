<html>
    <head>
        <title>Lihat Jabatan Pegawai</title>
    </head>
    <body align="center">
        <h1>Lihat Data Jabatan Pegawai</h1>
        <hr>
        <?php
            require 'config/database.php';
            $idjp = mysqli_real_escape_string($koneksi, $_GET['idjp']);
            $sql = "SELECT jp.*, p.namalengkap, j.namajabatan
                    FROM jabatanpegawai jp
                    LEFT JOIN pegawai p ON jp.nip = p.nip
                    LEFT JOIN jabatan j ON jp.kodejabatan = j.kodejabatan
                    WHERE jp.idjp = '$idjp'";
            $query  = mysqli_query($koneksi, $sql);
            $row   = mysqli_fetch_array($query);
        ?>
        <table align="center">
            <tr>
                <td>ID</td>
                <td>: <?php echo htmlspecialchars($row['idjp']); ?></td>
            </tr>
            <tr>
                <td>NIP</td>
                <td>: <?php echo htmlspecialchars($row['nip']); ?> (<?php echo htmlspecialchars($row['namalengkap']); ?>)</td>
            </tr>
            <tr>
                <td>Kode Jabatan</td>
                <td>: <?php echo htmlspecialchars($row['kodejabatan']); ?> (<?php echo htmlspecialchars($row['namajabatan']); ?>)</td>
            </tr>
            <tr>
                <td>Status</td>
                <td>: <?php echo $row['status'] == '1' ? 'Aktif' : 'Non-Aktif'; ?></td>
            </tr>
            <tr>
                <td>Periode</td>
                <td>: <?php echo htmlspecialchars($row['periode']); ?></td>
            </tr>
        </table>
        <hr>
        <a href="index.php">Kembali</a>
    </body>
</html>
