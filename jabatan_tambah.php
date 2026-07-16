<html>
    <head>
        <title>Tambah Jabatan</title>
    </head>
    <body align="center">
        <h1>Input Data Jabatan</h1>
        <hr>
        <form name="ftambahjabatan" action="jabatan_simpan.php" method="post">
            <table align="center">
                <tr>
                    <td>Kode Jabatan</td>
                    <td>: <input name="kodejabatan" size="10" maxlength="5" placeholder="Kode Jabatan"></td>
                </tr>
                <tr>
                    <td>Nama Jabatan</td>
                    <td>: <input name="namajabatan" size="30" maxlength="20" placeholder="Nama Jabatan"></td>
                </tr>
                <tr>
                    <td>Level</td>
                    <td>: <input name="level" size="10" maxlength="5" placeholder="Level"></td>
                </tr>
                <tr>
                    <td>Gaji</td>
                    <td>: <input name="gaji" type="number" size="15" placeholder="Gaji"></td>
                </tr>
            </table>
            <hr>
                <input type="submit" value="Simpan">
                <input type="reset" value="Reset">
                &nbsp; <a href="index.php">Kembali</a>
        </form>
    </body>
</html>
