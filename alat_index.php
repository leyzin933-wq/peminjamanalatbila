<?php 
session_start();
include 'koneksi.php';
if($_SESSION['level'] == ""){ header("location:login.php"); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Alat - SMKN 3 Teluk Kuantan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --pink-bg: #fff0f6;
            --pink-main: #ff85c0;
            --pink-hover: #f759ab;
            --sidebar-color: #fff;
        }
        body { background: var(--pink-bg); font-family: 'Poppins', sans-serif; margin: 0; display: flex; min-height: 100vh; }
        
        /* Sidebar */
        .sidebar { width: 260px; background: var(--sidebar-color); height: 100vh; position: fixed; padding: 20px; box-shadow: 2px 0 10px rgba(255,182,193,0.2); }
        .sidebar h3 { color: var(--pink-main); text-align: center; margin-bottom: 30px; font-size: 20px; }
        .sidebar a { display: block; padding: 12px; margin-bottom: 8px; text-decoration: none; color: #777; border-radius: 12px; transition: 0.3s; }
        .sidebar a:hover { background: #fff0f5; color: var(--pink-main); transform: translateX(5px); }
        .sidebar a i { margin-right: 10px; color: var(--pink-main); }
        .sidebar hr { border: 0.5px solid #ffeef8; }

        /* Content */
        .main { margin-left: 300px; padding: 40px; width: calc(100% - 300px); display: flex; flex-direction: column; min-height: 100vh; }
        .container { background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(255,133,192,0.1); }
        
        table { width: 100%; border-collapse: collapse; margin-top: 20px; border-radius: 10px; overflow: hidden; }
        th { background-color: var(--pink-main); color: white; padding: 15px; font-weight: 500; }
        td { border-bottom: 1px solid #ffeef8; padding: 12px; text-align: center; color: #555; }
        
        .btn-tambah { background: var(--pink-main); color: white; padding: 10px 20px; text-decoration: none; border-radius: 10px; font-weight: 600; display: inline-block; margin-bottom: 20px; box-shadow: 0 4px 10px rgba(255,133,192,0.3); }
        .btn-tambah:hover { background: var(--pink-hover); }
        
        .badge { padding: 5px 12px; border-radius: 20px; color: white; font-size: 11px; font-weight: bold; }
        .bg-baik { background: #74ebd5; }
        .bg-rusak { background: #ff7875; }

        footer { margin-top: auto; text-align: center; padding: 30px 0; color: #999; font-size: 13px; }
        .footer-name { font-weight: 600; color: var(--pink-main); }
    </style>
</head>
<body>

<div class="sidebar">
    <h3><i class="fas fa-heart"></i> Admin Cute</h3>
    <a href="admin_dashboard.php"><i class="fas fa-th-large"></i> Dashboard</a>
    <a href="user_index.php"><i class="fas fa-user-friends"></i> Kelola User</a>
    <a href="kategori_index.php"><i class="fas fa-tags"></i> Kategori Alat</a>
    <a href="alat_index.php"><i class="fas fa-magic"></i> Data Alat</a>
    <a href="peminjaman_index.php"><i class="fas fa-calendar-check"></i> Peminjaman</a>
    <a href="pengembalian_index.php"><i class="fas fa-sync-alt"></i> Pengembalian</a>
    <a href="log_aktivitas.php"><i class="fas fa-paw"></i> Log Aktivitas</a>
    <a href="laporan_peminjaman.php"><i class="fas fa-print"></i> Cetak Laporan</a>
    <hr>
    <a href="logout.php" style="color: #ff7875;"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<div class="main">
    <div class="container">
        <h2><i class="fas fa-toolbox" style="color: var(--pink-main);"></i> Daftar Alat Inventaris</h2>
        <a href="alat_tambah.php" class="btn-tambah"><i class="fas fa-plus-circle"></i> Tambah Alat Baru</a>
        
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Alat</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Kondisi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                $sql = "SELECT alat.*, kategori.nama_kategori FROM alat JOIN kategori ON alat.id_kategori = kategori.id_kategori";
                $query = mysqli_query($koneksi, $sql);
                while($d = mysqli_fetch_array($query)){
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><strong><?php echo $d['nama_alat']; ?></strong></td>
                    <td><?php echo $d['nama_kategori']; ?></td>
                    <td><?php echo $d['stok']; ?> unit</td>
                    <td>
                        <span class="badge <?php echo ($d['kondisi'] == 'Baik') ? 'bg-baik' : 'bg-rusak'; ?>">
                            <?php echo $d['kondisi']; ?>
                        </span>
                    </td>
                    <td>
                        <a href="alat_edit.php?id=<?php echo $d['id_alat']; ?>" style="color: #40a9ff;"><i class="fas fa-edit"></i></a> | 
                        <a href="alat_hapus.php?id=<?php echo $d['id_alat']; ?>" onclick="return confirm('Hapus alat ini?')" style="color: #ff4d4f;"><i class="fas fa-trash-alt"></i></a>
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