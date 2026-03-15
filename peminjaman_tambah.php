<?php 
include 'koneksi.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Peminjaman</title>
    <style>
        body { background: linear-gradient(135deg, #FFC0CB 0%, #ADD8E6 100%); font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .form-box { background: white; padding: 30px; border-radius: 15px; width: 450px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        h2 { color: #FF69B4; text-align: center; }
        label { font-size: 13px; color: #666; font-weight: bold; }
        input, select { width: 100%; padding: 10px; margin: 5px 0 15px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        .btn-simpan { width: 100%; padding: 12px; background: #FF69B4; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>Input Peminjaman</h2>
        <form action="peminjaman_proses.php" method="post">
            <label>Pilih Peminjam (User)</label>
            <select name="id_user" required>
                <?php 
                $u = mysqli_query($koneksi, "SELECT * FROM users WHERE level='peminjam'");
                while($user = mysqli_fetch_array($u)){
                    echo "<option value='".$user['id_user']."'>".$user['nama']."</option>";
                }
                ?>
            </select>

            <label>Pilih Alat</label>
            <select name="id_alat" required>
                <?php 
                $a = mysqli_query($koneksi, "SELECT * FROM alat WHERE stok > 0 AND kondisi='Baik'");
                while($alat = mysqli_fetch_array($a)){
                    echo "<option value='".$alat['id_alat']."'>".$alat['nama_alat']." (Stok: ".$alat['stok'].")</option>";
                }
                ?>
            </select>

            <label>Tanggal Pinjam</label>
            <input type="date" name="tgl_pinjam" required>

            <label>Tanggal Rencana Kembali</label>
            <input type="date" name="tgl_kembali" required>

            <button type="submit" class="btn-simpan">Ajukan Peminjaman</button>
            <a href="peminjaman_index.php" style="display:block; text-align:center; margin-top:10px; color:#666; text-decoration:none; font-size:13px;">Batal</a>
        </form>
    </div>
</body>
</html>