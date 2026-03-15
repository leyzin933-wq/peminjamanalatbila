<!DOCTYPE html>
<html>
<head>
    <title>Tambah User</title>
    <style>
        body { background: linear-gradient(135deg, #FFC0CB 0%, #ADD8E6 100%); font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .form-box { background: white; padding: 30px; border-radius: 15px; width: 350px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        h2 { color: #FF69B4; text-align: center; }
        input, select { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        .btn-simpan { width: 100%; padding: 10px; background: #FF69B4; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
        .btn-simpan:hover { background: #ff4da6; }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>Tambah User</h2>
        <form action="user_proses_tambah.php" method="post" autocomplete="off">
            
            <input type="text" name="nama" placeholder="Nama Lengkap" required>
            
            <input type="text" name="username" placeholder="Username" required autocomplete="off">
            
            <input type="password" name="password" placeholder="Password" required autocomplete="new-password">
            
            <select name="level">
                <option value="admin">Admin</option>
                <option value="petugas">Petugas</option>
                <option value="peminjam">Peminjam</option>
            </select>
            
            <button type="submit" class="btn-simpan">Simpan Data</button>
            <a href="user_index.php" style="display:block; text-align:center; margin-top:15px; color:#666; text-decoration:none; font-size: 14px;">Batal</a>
        </form>
    </div>
</body>
</html>