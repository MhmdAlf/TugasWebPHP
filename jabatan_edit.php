<html>
    <head>
        <title>Edit Jabatan</title>
    </head>
    <body align="center">
        <h1>Edit Data Jabatan</h1>
        <hr>
        <?php
            require 'config/database.php';
            $kodejabatan = mysqli_real_escape_string($koneksi, $_GET['kodejabatan']);
            $sql = "SELECT * FROM jabatan WHERE kodejabatan = '$kodejabatan'";
            $query  = mysqli_query($koneksi, $sql);
            $row   = mysqli_fetch_array($query);
        ?>
        <form name="fjabatanedit" action="jabatan_update.php" method="post">
            <input type="hidden" name="kodejabatanawal" value="<?php echo htmlspecialchars($kodejabatan); ?>" />
            <table align="center">
                <tr>
                    <td>Kode Jabatan</td>
                    <td>: <input name="kodejabatan" size="10" maxlength="5" value="<?php echo htmlspecialchars($row['kodejabatan']); ?>"></td>
                </tr>
                <tr>
                    <td>Nama Jabatan</td>
                    <td>: <input name="namajabatan" size="30" maxlength="20" value="<?php echo htmlspecialchars($row['namajabatan']); ?>"></td>
                </tr>
                <tr>
                    <td>Level</td>
                    <td>: <input name="level" size="10" maxlength="5" value="<?php echo htmlspecialchars($row['level']); ?>"></td>
                </tr>
                <tr>
                    <td>Gaji</td>
                    <td>: <input name="gaji" type="number" size="15" value="<?php echo htmlspecialchars($row['gaji']); ?>"></td>
                </tr>
            </table>
            <hr>
                <input type="submit" value="Simpan">
                <input type="reset" value="Reset">
                &nbsp; <a href="index.php">Kembali</a>
        </form>
    </body>
</html>
