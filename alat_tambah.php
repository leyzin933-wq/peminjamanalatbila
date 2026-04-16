<?php 
session_start();
include 'koneksi.php';
if($_SESSION['level'] == ""){ header("location:login.php"); }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Alat - SMKN 3 Teluk Kuantan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #fff0f6; font-family: 'Poppins', sans-serif; display: flex; min-height: 100vh; margin:0; }
        /* Reuse Sidebar Style */
        .sidebar { width: 260px; background: white; height: 100vh; position: fixed; padding: 20px; box-shadow: 2px 0 10px rgba(0,0,0,0.05); }
        .sidebar h3 { color: #ff85c0; text-align: center; margin-bottom: 30px; }
        .sidebar a { display: block; padding: 12px; margin-bottom: 8px; text-decoration: none; color: #555; border-radius: 10px; transition: 0.3s; }
        .sidebar a:hover { background: #fff0f6; color: #ff85c0; }
        .sidebar a i { margin-right: 10px; color: #ff85c0; }

        .main { margin-left: 300px; padding: 40px; width: calc(100% - 300px); display: flex; flex-direction: column; align-items: center; }
        .form-box { background: white; padding: 40px; border-radius: 25px; width: 450px; box-shadow: 0 10px 25px rgba(255,133,192,0.1); border: 2px solid #fff0f6; }
        h2 { color: #ff85c0; text-align: center; margin-bottom: 25px; }
        label { font-size: 13px; color: #888; font-weight: 600; margin-left: 5px; }
        input, select { width: 100%; padding: 12px; margin: 8px 0 20px 0; border: 1px solid #ffeef8; border-radius: 12px; box-sizing: border-box; background: #fffafc; }
        .btn-simpan { width: 100%; padding: 14px; background: #ff85c0; color: white; border: none; border-radius: 12px; cursor: pointer; font-weight: bold; box-shadow: 0 4px 10px rgba(255,133,192,0.3); }
        
        footer { width: 100%; margin-top: auto; text-align: center; padding: 20px 0; color: #999; font-size: 13px; }
        .footer-name { font-weight: 600; color: #ff85c0; }
    </style>
</head>
<body>

<div class="sidebar">
    <h3><i class="fas fa-heart"></i> Admin Cute</h3>
    <a href="admin_dashboard.php"><i class="fas fa-th-large"></i> Dashboard</a>
    <a href="alat_index.php"><i class="fas fa-magic"></i> Data Alat</a>
    <a href="logout.php" style="color: #ff7875;"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<div class="main">
    <div class="form-box">
        <h2><i class="fas fa-plus-circle"></i> Tambah Alat</h2>
        <form action="alat_proses_tambah.php" method="post">
            <label>Nama Alat</label>
            <input type="text" name="nama_alat" placeholder="Contoh: Kamera Canon" required>
            
            <label>Kategori</label>
            <select name="id_kategori" required>
                <option value="">-- Pilih Kategori --</option>
                <?php 
                $kat = mysqli_query($koneksi, "SELECT * FROM kategori");
                while($k = mysqli_fetch_array($kat)){
                    echo "<option value='".$k['id_kategori']."'>".$k['nama_kategori']."</option>";
                }
                ?>
            </select>
            
            <label>Jumlah Stok</label>
            <input type="number" name="stok" placeholder="0" required>
            
            <label>Kondisi Alat</label>
            <select name="kondisi">
                <option value="Baik">✨ Baik</option>
                <option value="Rusak">❌ Rusak</option>
            </select>
            
            <button type="submit" class="btn-simpan">Simpan Data</button>
            <a href="alat_index.php" style="display:block; text-align:center; margin-top:15px; color:#aaa; text-decoration:none; font-size: 13px;">Batal & Kembali</a>
        </form>
    </div>

    <footer>
        <p>&copy; <?php echo date('Y'); ?> <span class="footer-name">FIRYAL NABILA SAFITRI</span> | SMKN 3 TELUK KUANTAN</p>
    </footer>
</div>
</body>
</html>