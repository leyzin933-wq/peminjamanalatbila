<!DOCTYPE html>
<html lang="id">
<head>
    <title>Tambah Kategori - SMKN 3 Teluk Kuantan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #fff0f6; font-family: 'Poppins', sans-serif; margin: 0; display: flex; }
        .sidebar { width: 260px; background: white; height: 100vh; position: fixed; padding: 20px; box-shadow: 2px 0 10px rgba(0,0,0,0.05); }
        .sidebar h3 { color: #ff85c0; text-align: center; margin-bottom: 30px; }
        .sidebar a { display: block; padding: 12px; margin-bottom: 8px; text-decoration: none; color: #777; border-radius: 12px; transition: 0.3s; }
        .sidebar a i { margin-right: 10px; color: #ff85c0; }

        .main { margin-left: 280px; padding: 40px; width: calc(100% - 280px); display: flex; flex-direction: column; align-items: center; min-height: 100vh; }
        .form-box { background: white; padding: 40px; border-radius: 25px; width: 400px; box-shadow: 0 10px 25px rgba(255,133,192,0.1); border: 2px solid #fff0f6; text-align: center; }
        h2 { color: #ff85c0; margin-bottom: 25px; }
        input { width: 100%; padding: 12px; margin: 15px 0; border: 1px solid #ffeef8; border-radius: 12px; box-sizing: border-box; background: #fffafc; font-family: 'Poppins'; }
        .btn-simpan { width: 100%; padding: 14px; background: #ff85c0; color: white; border: none; border-radius: 12px; cursor: pointer; font-weight: bold; box-shadow: 0 4px 10px rgba(255,133,192,0.2); }
        
        footer { margin-top: auto; text-align: center; padding: 20px 0; color: #999; font-size: 12px; width: 100%; }
        .footer-name { font-weight: 600; color: #ff85c0; }
    </style>
</head>
<body>

<div class="sidebar">
    <h3><i class="fas fa-cat"></i> Admin Menu</h3>
    <a href="admin_dashboard.php"><i class="fas fa-th-large"></i> Dashboard</a>
    <a href="kategori_index.php"><i class="fas fa-tags"></i> Kategori Alat</a>
    <hr style="border: 0.5px solid #ffeef8;">
    <a href="logout.php" style="color: #ff7875;"><i class="fas fa-door-open"></i> Logout</a>
</div>

<div class="main">
    <div class="form-box">
        <h2><i class="fas fa-plus-circle"></i> Tambah Kategori</h2>
        <form action="kategori_proses_tambah.php" method="post">
            <label style="font-size: 14px; color: #888;">Nama Kategori Baru</label>
            <input type="text" name="nama_kategori" placeholder="Misal: Elektronik, Kayu, dll" required>
            <button type="submit" class="btn-simpan">Simpan Kategori ✨</button>
            <a href="kategori_index.php" style="display:block; margin-top:15px; color:#aaa; text-decoration:none; font-size: 13px;">Batal & Kembali</a>
        </form>
    </div>

    <footer>
        <p>&copy; <?php echo date('Y'); ?> <span class="footer-name">FIRYAL NABILA SAFITRI</span> | SMKN 3 TELUK KUANTAN</p>
    </footer>
</div>

</body>
</html>