<?php 
session_start();
include 'koneksi.php';

// Memastikan hanya Admin yang bisa akses
if($_SESSION['level'] != "admin"){ 
    header("location:login.php"); 
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Peminjaman - Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --pink-soft: #FFB6C1;
            --pink-bright: #FF69B4;
            --pink-hover: #FFC0CB;
            --bg-light: #FFF0F5;
        }

        body { 
            margin: 0;
            font-family: 'Poppins', sans-serif; 
            background: var(--bg-light);
            display: flex;
        }

        /* Sidebar Styling */
        .sidebar {
            width: 250px;
            background: white;
            height: 100vh;
            position: fixed;
            box-shadow: 2px 0 10px rgba(0,0,0,0.05);
            display: flex;
            flex-direction: column;
            padding: 20px 0;
        }

        .sidebar-header {
            padding: 0 20px 20px;
            text-align: center;
            border-bottom: 2px dashed var(--pink-soft);
            margin-bottom: 20px;
        }

        .sidebar-header h3 {
            color: var(--pink-bright);
            font-size: 18px;
            margin: 0;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-menu li a {
            padding: 15px 25px;
            display: flex;
            align-items: center;
            text-decoration: none;
            color: #777;
            transition: 0.3s;
            font-weight: 500;
        }

        .sidebar-menu li a i {
            width: 20px; /* Lebar tetap agar teks sejajar */
            margin-right: 15px;
            color: var(--pink-soft);
            display: inline-flex;
            justify-content: center;
        }

        .sidebar-menu li a:hover {
            background: var(--bg-light);
            color: var(--pink-bright);
            padding-left: 35px;
        }

        .sidebar-menu li a.active {
            background: var(--pink-soft);
            color: white;
        }

        .sidebar-menu li a.active i {
            color: white;
        }

        /* Main Content Styling */
        .main-content {
            margin-left: 250px;
            width: calc(100% - 250px);
            padding: 30px;
            min-height: 100vh;
        }

        .container { 
            background: white; 
            padding: 30px; 
            border-radius: 20px; 
            box-shadow: 0 5px 20px rgba(255, 182, 193, 0.2); 
        }

        h2 { 
            color: var(--pink-bright); 
            margin-top: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        table { width: 100%; border-collapse: collapse; margin-top: 20px; border-radius: 10px; overflow: hidden; }
        th { background-color: var(--pink-soft); color: white; padding: 15px; font-weight: 600; }
        td { border-bottom: 1px solid #eee; padding: 12px; text-align: center; font-size: 14px; color: #555; }
        tr:hover { background-color: #FFF9FA; }
        
        .badge { padding: 6px 12px; border-radius: 20px; color: white; font-size: 11px; font-weight: bold; }
        .kuning { background: #f1c40f; } 
        .hijau { background: #2ecc71; }  
        .merah { background: #e74c3c; }
        
        .btn-tambah { 
            background: var(--pink-bright); 
            color: white; 
            padding: 10px 20px; 
            text-decoration: none; 
            border-radius: 12px; 
            float: right; 
            font-weight: bold;
            font-size: 14px;
            box-shadow: 0 4px 10px rgba(255, 105, 180, 0.3);
            transition: 0.3s;
        }
        
        .btn-tambah:hover { transform: translateY(-2px); background: #ff4da6; }

        .action-link { text-decoration: none; color: #3498db; font-weight: bold; }
        .action-link:hover { color: var(--pink-bright); }

        footer {
            text-align: center;
            margin-top: 30px;
            color: #aaa;
            font-size: 12px;
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-header">
            <h3>🌸 Admin Panel 🌸</h3>
        </div>
        <ul class="sidebar-menu">
            <li><a href="admin_dashboard.php"><i data-lucide="layout-dashboard"></i> Dashboard</a></li>
            <li><a href="user_index.php"><i data-lucide="users"></i> Data User</a></li>
            <li><a href="alat_index.php"><i data-lucide="package"></i> Data Alat</a></li>
            <li><a href="kategori_index.php"><i data-lucide="tags"></i> Kategori</a></li>
            <li><a href="peminjaman_index.php" class="active"><i data-lucide="clipboard-list"></i> Peminjaman</a></li>
            <li><a href="pengembalian_index.php"><i data-lucide="refresh-cw"></i> Pengembalian</a></li>
            <li><a href="log_aktivitas.php"><i data-lucide="activity"></i> Log Aktivitas</a></li>
            <li><a href="laporan_peminjaman.php"><i data-lucide="printer"></i> Cetak Laporan</a></li>
            <li><a href="logout.php" onclick="return confirm('Yakin ingin keluar?')"><i data-lucide="log-out"></i> Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="container">
            <a href="peminjaman_tambah.php" class="btn-tambah">✨ Input Transaksi</a>
            <h2><i data-lucide="shopping-cart"></i> Data Peminjaman Alat</h2>
            
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Peminjam</th>
                        <th>Alat</th>
                        <th>Tgl Pinjam</th>
                        <th>Tgl Kembali</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    $sql = "SELECT peminjaman.*, users.nama, alat.nama_alat 
                            FROM peminjaman 
                            JOIN users ON peminjaman.id_user = users.id_user 
                            JOIN alat ON peminjaman.id_alat = alat.id_alat
                            WHERE peminjaman.status != 'Selesai'
                            ORDER BY id_peminjaman DESC";
                    
                    $query = mysqli_query($koneksi, $sql);
                    while($d = mysqli_fetch_array($query)){
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><b><?php echo $d['nama']; ?></b></td>
                            <td><?php echo $d['nama_alat']; ?></td>
                            <td><?php echo $d['tgl_pinjam']; ?></td>
                            <td><?php echo $d['tgl_kembali']; ?></td>
                            <td>
                                <?php 
                                $st = $d['status'];
                                if($st == "Menunggu") echo "<span class='badge kuning'>Menunggu</span>";
                                elseif($st == "Disetujui") echo "<span class='badge hijau'>Disetujui</span>";
                                else echo "<span class='badge merah'>Ditolak</span>";
                                ?>
                            </td>
                            <td>
                                <a href="peminjaman_edit.php?id=<?php echo $d['id_peminjaman']; ?>" class="action-link">Ubah Status</a> | 

                                <?php if($d['status'] == 'Disetujui'){ ?>
                                    <a href="peminjaman_selesai.php?id=<?php echo $d['id_peminjaman']; ?>" 
                                       style="color: #2ecc71; font-weight: bold; text-decoration: none;" 
                                       onclick="return confirm('Proses pengembalian alat ini?')">Selesai</a> |
                                <?php } ?>

                                <a href="peminjaman_hapus.php?id=<?php echo $d['id_peminjaman']; ?>" 
                                   style="color: #e74c3c; text-decoration: none; font-weight: bold;" 
                                   onclick="return confirm('Hapus data transaksi ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php 
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <footer>
            <p>&copy; <?php echo date('Y'); ?> 🌸 FIRYAL NABILA SAFITRI | SMKN 3 TELUK KUANTAN 🌸</p>
        </footer>
    </div>

    <script>
      // Inisialisasi ikon Lucide
      lucide.createIcons();
    </script>
</body>
</html>