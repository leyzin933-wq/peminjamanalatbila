<!DOCTYPE html>
<html>
<head>
    <title>Tambah Kategori</title>
    <style>
        body { background: linear-gradient(135deg, #FFC0CB 0%, #ADD8E6 100%); font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .form-box { background: white; padding: 30px; border-radius: 15px; width: 350px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        h2 { color: #FF69B4; text-align: center; }
        input { width: 100%; padding: 10px; margin: 15px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        .btn-simpan { width: 100%; padding: 12px; background: #FF69B4; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>Tambah Kategori</h2>
        <form action="kategori_proses_tambah.php" method="post">
            <label style="font-size: 14px; color: #666;">Nama Kategori</label>
            <input type="text" name="nama_kategori" placeholder="Contoh: Elektronik / Musik" required>
            
            <button type="submit" class="btn-simpan">Simpan Kategori</button>
            <a href="kategori_index.php" style="display:block; text-align:center; margin-top:10px; color:#666; text-decoration:none; font-size:13px;">Batal</a>
        </form>
    </div>
</body>
</html>