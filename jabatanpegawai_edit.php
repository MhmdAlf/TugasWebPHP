<html>
    <head>
        <title>Edit Jabatan Pegawai</title>
    </head>
    <body align="center">
        <h1>Edit Data Jabatan Pegawai</h1>
        <hr>
        <?php
            require 'config/database.php';
            $idjp = mysqli_real_escape_string($koneksi, $_GET['idjp']);
            $sql = "SELECT * FROM jabatanpegawai WHERE idjp = '$idjp'";
            $query  = mysqli_query($koneksi, $sql);
            $row   = mysqli_fetch_array($query);

            // membuat function untuk set aktif radio button
            function active_radio_button($value,$input){
                $result =  $value==$input?'checked':'';
                return $result;
            }
        ?>
        <form name="fjabatanpegawaiedit" action="jabatanpegawai_update.php" method="post">
            <input type="hidden" name="idjp" value="<?php echo htmlspecialchars($row['idjp']); ?>" />
            <table align="center">
                <tr>
                    <td>NIP</td>
                    <td>: <select name="nip">
                        <option value="">-- Pilih Pegawai --</option>
                        <?php
                            $sqlp = "SELECT nip, namalengkap FROM pegawai";
                            $hasilp = mysqli_query($koneksi, $sqlp);
                            while($p = mysqli_fetch_array($hasilp)){
                                $selected = $p['nip'] == $row['nip'] ? 'selected' : '';
                                echo "<option value='".htmlspecialchars($p['nip'])."' $selected>".htmlspecialchars($p['nip'])." - ".htmlspecialchars($p['namalengkap'])."</option>";
                            }
                        ?>
                    </select></td>
                </tr>
                <tr>
                    <td>Kode Jabatan</td>
                    <td>: <select name="kodejabatan">
                        <option value="">-- Pilih Jabatan --</option>
                        <?php
                            $sqlj = "SELECT kodejabatan, namajabatan FROM jabatan";
                            $hasilj = mysqli_query($koneksi, $sqlj);
                            while($j = mysqli_fetch_array($hasilj)){
                                $selected = $j['kodejabatan'] == $row['kodejabatan'] ? 'selected' : '';
                                echo "<option value='".htmlspecialchars($j['kodejabatan'])."' $selected>".htmlspecialchars($j['kodejabatan'])." - ".htmlspecialchars($j['namajabatan'])."</option>";
                            }
                        ?>
                    </select></td>
                </tr>
                <tr>
                    <td>Status</td>
                    <td>:
                        <input type="radio" name="status" value="1" <?php echo active_radio_button("1", $row['status']); ?>>Aktif
                        <input type="radio" name="status" value="0" <?php echo active_radio_button("0", $row['status']); ?>>Non-Aktif
                    </td>
                </tr>
                <tr>
                    <td>Periode</td>
                    <td>: <input name="periode" size="15" maxlength="15" value="<?php echo htmlspecialchars($row['periode']); ?>"></td>
                </tr>
            </table>
            <hr>
                <input type="submit" value="Simpan">
                <input type="reset" value="Reset">
                &nbsp; <a href="index.php">Kembali</a>
        </form>
    </body>
</html>
