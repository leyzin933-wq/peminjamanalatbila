<?php 
include 'koneksi.php';
session_start();
if($_SESSION['level'] != "admin"){ header("location:login.php"); }

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM users WHERE id_user='$id'");
$d = mysqli_fetch_array($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - SMK N 3 TELUK KUANTAN</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --pink-soft: #fff0f6;
            --pink-accent: #ff85c0;
            --pink-hover: #f759ab;
            --text-color: #5d5d5d;
        }

        body { 
            background: var(--pink-soft); 
            font-family: 'Poppins', sans-serif; 
            margin: 0; 
            display: flex; 
            min-height: 100vh;
        }
        
        .sidebar { 
            width: 260px; background: white; height: 100vh; position: fixed; padding: 20px; 
            box-shadow: 4px 0 15px rgba(255,133,192,0.1); z-index: 100;
        }
        .sidebar h3 { color: var(--pink-accent); text-align: center; margin-bottom: 30px; display: flex; align-items: center; justify-content: center; gap: 10px;}
        .sidebar a { 
            display: flex; align-items: center; padding: 12px 15px; margin-bottom: 8px; 
            text-decoration: none; color: #777; border-radius: 15px; transition: 0.3s; 
        }
        .sidebar a:hover, .sidebar a.active { background: #fff0f5; color: var(--pink-accent); transform: translateX(5px); }
        .sidebar a i { margin-right: 12px; width: 20px; text-align: center; color: var(--pink-accent); }

        .main { margin-left: 280px; padding: 40px; width: calc(100% - 280px); display: flex; flex-direction: column; }
        
        .container { background: white; padding: 35px; border-radius: 25px; box-shadow: 0 10px 30px rgba(0,0,0,0.03); max-width: 500px; }

        label { display: block; margin-bottom: 8px; font-weight: 600; font-size: 13px; color: #666; }
        input, select { 
            width: 100%; padding: 12px; margin-bottom: 20px; border: 1px solid #ffeef8; 
            border-radius: 12px; box-sizing: border-box; background: #fafafa;
        }

        .btn-update { 
            background: linear-gradient(135deg, #ff85c0, #ffc1e3); color: white; padding: 12px; 
            border: none; width: 100%; border-radius: 12px; font-weight: 600; cursor: pointer;
        }

        footer { margin-top: auto; text-align: center; padding: 30px 0; color: #bbb; font-size: 13px; }
        .footer-name { font-weight: 600; color: var(--pink-accent); }
    </style>
</head>
<body>

<div class="sidebar">
    <h3><i class="fas fa-paw"></i> Admin Pinky</h3>
    <a href="admin_dashboard.php"><i class="fas fa-cat"></i> Dashboard</a>
    <a href="user_index.php" class="active"><i class="fas fa-user-astronaut"></i> Kelola User</a>
    <a href="alat_index.php"><i class="fas fa-magic"></i> Data Alat</a>
    <a href="kategori_index.php"><i class="fas fa-tags"></i> Kategori Alat</a>
    <a href="peminjaman_index.php"><i class="fas fa-calendar-heart"></i> Peminjaman</a>
    <a href="pengembalian_index.php"><i class="fas fa-rotate-left"></i> Pengembalian</a>
    <a href="laporan_index.php"><i class="fas fa-print"></i> Cetak Laporan</a>
    <a href="log_aktivitas.php"><i class="fas fa-scroll"></i> Log Aktivitas</a>
    <hr style="border: 0; border-top: 1px solid #ffeef8; margin: 20px 0;">
    <a href="logout.php" style="color: #ff7875;"><i class="fas fa-right-from-bracket"></i> Logout</a>
</div>

<div class="main">
    <h2 style="margin-bottom: 20px;"><i class="fas fa-user-edit" style="color:var(--pink-accent);"></i> Edit Data User</h2>
    
    <div class="container">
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

            <button type="submit" class="btn-update">Update Data User</button>
            <a href="user_index.php" style="display:block; text-align:center; margin-top:15px; color:#aaa; text-decoration:none; font-size:13px;">Kembali</a>
        </form>
    </div>

    <footer>
        <p>&copy; <?php echo date('Y'); ?> <span class="footer-name">FIRYAL NABILA SAFITRI</span> | SMKN 3 TELUK KUANTAN</p>
    </footer>
</div>

</body>
</html>