<html>
    <head>
        <title>Tambah Jabatan Pegawai</title>
    </head>
    <body align="center">
        <h1>Input Data Jabatan Pegawai</h1>
        <hr>
        <?php require 'config/database.php'; ?>
        <form name="ftambahjabatanpegawai" action="jabatanpegawai_simpan.php" method="post">
            <table align="center">
                <tr>
                    <td>NIP</td>
                    <td>: <select name="nip">
                        <option value="">-- Pilih Pegawai --</option>
                        <?php
                            $sql = "SELECT nip, namalengkap FROM pegawai";
                            $hasil = mysqli_query($koneksi, $sql);
                            while($row = mysqli_fetch_array($hasil)){
                                echo "<option value='".htmlspecialchars($row['nip'])."'>".htmlspecialchars($row['nip'])." - ".htmlspecialchars($row['namalengkap'])."</option>";
                            }
                        ?>
                    </select></td>
                </tr>
                <tr>
                    <td>Kode Jabatan</td>
                    <td>: <select name="kodejabatan">
                        <option value="">-- Pilih Jabatan --</option>
                        <?php
                            $sql = "SELECT kodejabatan, namajabatan FROM jabatan";
                            $hasil = mysqli_query($koneksi, $sql);
                            while($row = mysqli_fetch_array($hasil)){
                                echo "<option value='".htmlspecialchars($row['kodejabatan'])."'>".htmlspecialchars($row['kodejabatan'])." - ".htmlspecialchars($row['namajabatan'])."</option>";
                            }
                        ?>
                    </select></td>
                </tr>
                <tr>
                    <td>Status</td>
                    <td>:
                        <input type="radio" name="status" value="1">Aktif
                        <input type="radio" name="status" value="0">Non-Aktif
                    </td>
                </tr>
                <tr>
                    <td>Periode</td>
                    <td>: <input name="periode" size="15" maxlength="15" placeholder="cth: 2026 - 2028"></td>
                </tr>
            </table>
            <hr>
                <input type="submit" value="Simpan">
                <input type="reset" value="Reset">
                &nbsp; <a href="index.php">Kembali</a>
        </form>
    </body>
</html>
