<?php 
include 'koneksi.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Alat</title>
    <style>
        body { background: linear-gradient(135deg, #FFC0CB 0%, #ADD8E6 100%); font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .form-box { background: white; padding: 30px; border-radius: 15px; width: 400px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        h2 { color: #FF69B4; text-align: center; }
        input, select { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        .btn-simpan { width: 100%; padding: 12px; background: #FF69B4; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>Tambah Alat Baru</h2>
        <form action="alat_proses_tambah.php" method="post">
            <input type="text" name="nama_alat" placeholder="Nama Alat" required>
            
            <select name="id_kategori" required>
                <option value="">-- Pilih Kategori --</option>
                <?php 
                $kat = mysqli_query($koneksi, "SELECT * FROM kategori");
                while($k = mysqli_fetch_array($kat)){
                    echo "<option value='".$k['id_kategori']."'>".$k['nama_kategori']."</option>";
                }
                ?>
            </select>
            
            <input type="number" name="stok" placeholder="Jumlah Stok" required>
            
            <select name="kondisi">
                <option value="Baik">Baik</option>
                <option value="Rusak">Rusak</option>
            </select>
            
            <button type="submit" class="btn-simpan">Simpan Alat</button>
            <a href="alat_index.php" style="display:block; text-align:center; margin-top:10px; color:#666; text-decoration:none;">Batal</a>
        </form>
    </div>
</body>
</html>