<?php 
session_start();
include 'koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM kategori WHERE id_kategori='$id'");
$d = mysqli_fetch_array($data);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Kategori</title>
    <style>
        body { background: linear-gradient(135deg, #FFC0CB 0%, #ADD8E6 100%); font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .form-box { background: white; padding: 30px; border-radius: 15px; width: 350px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        h2 { color: #FF69B4; text-align: center; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        .btn-update { width: 100%; padding: 10px; background: #FF69B4; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>Edit Kategori</h2>
        <form action="kategori_proses_edit.php" method="post">
            <input type="hidden" name="id_kategori" value="<?php echo $d['id_kategori']; ?>">
            
            <label>Nama Kategori</label>
            <input type="text" name="nama_kategori" value="<?php echo $d['nama_kategori']; ?>" required>
            
            <button type="submit" class="btn-update">Update Data</button>
            <a href="kategori_index.php" style="display:block; text-align:center; margin-top:15px; color:#666; text-decoration:none; font-size: 14px;">Batal</a>
        </form>
    </div>
</body>
</html>