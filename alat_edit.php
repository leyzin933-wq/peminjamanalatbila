<?php 
session_start();
include 'koneksi.php';
if($_SESSION['level'] == ""){ header("location:login.php"); }

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM alat WHERE id_alat='$id'");
$d = mysqli_fetch_array($data);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Alat</title>
    <style>
        body { background: linear-gradient(135deg, #FFC0CB 0%, #ADD8E6 100%); font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .form-box { background: white; padding: 30px; border-radius: 15px; width: 400px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        h2 { color: #FF69B4; text-align: center; }
        label { font-size: 13px; color: #666; font-weight: bold; }
        input, select { width: 100%; padding: 10px; margin: 5px 0 15px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        .btn-update { width: 100%; padding: 12px; background: #87CEEB; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>Edit Data Alat</h2>
        <form action="alat_proses_edit.php" method="post">
            <input type="hidden" name="id_alat" value="<?php echo $d['id_alat']; ?>">
            
            <label>Nama Alat</label>
            <input type="text" name="nama_alat" value="<?php echo $d['nama_alat']; ?>" required>
            
            <label>Kategori</label>
            <select name="id_kategori" required>
                <?php 
                $kat = mysqli_query($koneksi, "SELECT * FROM kategori");
                while($k = mysqli_fetch_array($kat)){
                    $selected = ($k['id_kategori'] == $d['id_kategori']) ? "selected" : "";
                    echo "<option value='".$k['id_kategori']."' $selected>".$k['nama_kategori']."</option>";
                }
                ?>
            </select>
            
            <label>Stok</label>
            <input type="number" name="stok" value="<?php echo $d['stok']; ?>" required>
            
            <label>Kondisi</label>
            <select name="kondisi">
                <option value="Baik" <?php if($d['kondisi'] == "Baik") echo "selected"; ?>>Baik</option>
                <option value="Rusak" <?php if($d['kondisi'] == "Rusak") echo "selected"; ?>>Rusak</option>
            </select>
            
            <button type="submit" class="btn-update">Update Alat</button>
            <a href="alat_index.php" style="display:block; text-align:center; margin-top:10px; color:#666; text-decoration:none; font-size: 13px;">Batal</a>
        </form>
    </div>
</body>
</html>