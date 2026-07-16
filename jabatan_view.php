<html>
    <head>
        <title>Lihat Jabatan</title>
    </head>
    <body align="center">
        <h1>Lihat Data Jabatan</h1>
        <hr>
        <?php
            require 'config/database.php';
            $kodejabatan = mysqli_real_escape_string($koneksi, $_GET['kodejabatan']);
            $sql = "SELECT * FROM jabatan WHERE kodejabatan = '$kodejabatan'";
            $query  = mysqli_query($koneksi, $sql);
            $row   = mysqli_fetch_array($query);
        ?>
        <table align="center">
            <tr>
                <td>Kode Jabatan</td>
                <td>: <?php echo htmlspecialchars($row['kodejabatan']); ?></td>
            </tr>
            <tr>
                <td>Nama Jabatan</td>
                <td>: <?php echo htmlspecialchars($row['namajabatan']); ?></td>
            </tr>
            <tr>
                <td>Level</td>
                <td>: <?php echo htmlspecialchars($row['level']); ?></td>
            </tr>
            <tr>
                <td>Gaji</td>
                <td>: <?php echo htmlspecialchars($row['gaji']); ?></td>
            </tr>
        </table>
        <hr>
        <a href="index.php">Kembali</a>
    </body>
</html>
