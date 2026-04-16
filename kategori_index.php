<?php 
session_start();
include 'koneksi.php';
if($_SESSION['level'] != "admin"){ header("location:login.php"); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kategori Alat - SMKN 3 Teluk Kuantan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --pink-soft: #fff0f6;
            --pink-main: #ff85c0;
            --pink-hover: #f759ab;
        }
        body { background: var(--pink-soft); font-family: 'Poppins', sans-serif; margin: 0; display: flex; min-height: 100vh; }
        
        /* Sidebar Navigation */
        .sidebar { width: 260px; background: white; height: 100vh; position: fixed; padding: 20px; box-shadow: 2px 0 10px rgba(255,133,192,0.1); }
        .sidebar h3 { color: var(--pink-main); text-align: center; margin-bottom: 30px; font-size: 18px; }
        .sidebar a { display: block; padding: 12px; margin-bottom: 8px; text-decoration: none; color: #777; border-radius: 12px; transition: 0.3s; }
        .sidebar a:hover { background: #fff0f5; color: var(--pink-main); transform: translateX(5px); }
        .sidebar a i { margin-right: 10px; color: var(--pink-main); }
        .sidebar hr { border: 0.5px solid #ffeef8; margin: 20px 0; }

        /* Main Content */
        .main { margin-left: 280px; padding: 40px; width: calc(100% - 280px); display: flex; flex-direction: column; }
        .container { background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(255,133,192,0.1); }
        
        h2 { color: #555; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; border-radius: 15px; overflow: hidden; }
        th { background-color: var(--pink-main); color: white; padding: 15px; font-weight: 500; }
        td { border-bottom: 1px solid #ffeef8; padding: 12px; text-align: center; color: #666; }
        
        .btn-tambah { background: var(--pink-main); color: white; padding: 10px 20px; text-decoration: none; border-radius: 12px; font-weight: 600; display: inline-block; transition: 0.3s; box-shadow: 0 4px 10px rgba(255,133,192,0.2); }
        .btn-tambah:hover { background: var(--pink-hover); transform: translateY(-2px); }

        footer { margin-top: auto; text-align: center; padding: 30px 0; color: #999; font-size: 13px; }
        .footer-name { font-weight: 600; color: var(--pink-main); }
    </style>
</head>
<body>

<div class="sidebar">
    <h3><i class="fas fa-cat"></i> Admin Menu</h3>
    <a href="admin_dashboard.php"><i class="fas fa-th-large"></i> Dashboard</a>
    <a href="user_index.php"><i class="fas fa-users-bubble"></i> Kelola User</a>
    <a href="alat_index.php"><i class="fas fa-magic"></i> Data Alat</a>
    <a href="kategori_index.php"><i class="fas fa-tags"></i> Kategori Alat</a>
    <a href="peminjaman_index.php"><i class="fas fa-calendar-check"></i> Peminjaman</a>
    <a href="pengembalian_index.php"><i class="fas fa-sync-alt"></i> Pengembalian</a>
    <a href="log_aktivitas.php"><i class="fas fa-paw"></i> Log Aktivitas</a>
    <a href="laporan_peminjaman.php"><i class="fas fa-print"></i> Cetak Laporan</a>
    <a href="kategori_index.php" style="background: #fff0f5; color: var(--pink-main);"><i class="fas fa-tags"></i> Kategori Alat</a>
    <hr>
    <a href="logout.php" style="color: #ff7875;"><i class="fas fa-door-open"></i> Logout</a>
</div>

<div class="main">
    <div class="container">
        <h2><i class="fas fa-ribbon" style="color: var(--pink-main);"></i> Manajemen Kategori</h2>
        <div style="display: flex; justify-content: space-between; align-items: center;">
             <p style="color: #888; font-size: 14px;">Kelola kategori alat inventaris di sini ✨</p>
             <a href="kategori_tambah.php" class="btn-tambah"><i class="fas fa-plus-circle"></i> Tambah Kategori</a>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                $query = mysqli_query($koneksi, "SELECT * FROM kategori");
                while($d = mysqli_fetch_array($query)){
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><strong><?php echo $d['nama_kategori']; ?></strong></td>
                    <td>
                        <a href="kategori_edit.php?id=<?php echo $d['id_kategori']; ?>" style="color: #40a9ff; margin-right: 10px;"><i class="fas fa-edit"></i></a>
                        <a href="kategori_hapus.php?id=<?php echo $d['id_kategori']; ?>" onclick="return confirm('Hapus kategori ini?')" style="color: #ff7875;"><i class="fas fa-trash-alt"></i></a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <footer>
        <p>&copy; <?php echo date('Y'); ?> <span class="footer-name">FIRYAL NABILA SAFITRI</span> | SMKN 3 TELUK KUANTAN</p>
    </footer>
</div>

</body>
</html>