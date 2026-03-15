<?php 
include 'koneksi.php';
session_start();
if($_SESSION['level'] != "admin"){ header("location:login.php"); }

// Mengambil ID dari URL
$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM users WHERE id_user='$id'");
$d = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <style>
        body { background: linear-gradient(135deg, #FFC0CB 0%, #ADD8E6 100%); font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .form-box { background: white; padding: 30px; border-radius: 15px; width: 350px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        h2 { color: #FF69B4; text-align: center; margin-bottom: 20px; }
        label { font-size: 12px; color: #666; }
        input, select { width: 100%; padding: 10px; margin: 8px 0 15px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        .btn-update { width: 100%; padding: 10px; background: #87CEEB; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
        .btn-update:hover { background: #5f9ea0; }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>Edit Data User</h2>
        <form action="user_proses_edit.php" method="post">
            <input type="hidden" name="id_user" value="<?php echo $d['id_user']; ?>">

            <label>Nama Lengkap</label>
            <input type="text" name="nama" value="<?php echo $d['nama']; ?>" required>

            <label>Username</label>
            <input type="text" name="username" value="<?php echo $d['username']; ?>" required>

            <label>Password (Kosongkan jika tidak ingin diubah)</label>
            <input type="password" name="password" placeholder="Password Baru">

            <label>Level Pengguna</label>
            <select name="level">
                <option value="admin" <?php if($d['level'] == 'admin') echo 'selected'; ?>>Admin</option>
                <option value="petugas" <?php if($d['level'] == 'petugas') echo 'selected'; ?>>Petugas</option>
                <option value="peminjam" <?php if($d['level'] == 'peminjam') echo 'selected'; ?>>Peminjam</option>
            </select>

            <button type="submit" class="btn-update">Update Data</button>
            <a href="user_index.php" style="display:block; text-align:center; margin-top:10px; color:#666; text-decoration:none; font-size:14px;">Batal</a>
        </form>
    </div>
</body>
</html>