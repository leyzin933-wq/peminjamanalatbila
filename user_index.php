<?php 
session_start();
include 'koneksi.php';
if($_SESSION['level'] != "admin"){ header("location:login.php"); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen User - SMK N 3 TELUK KUANTAN</title>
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
            color: var(--text-color);
        }
        
        /* Sidebar Styles */
        .sidebar { 
            width: 260px; 
            background: white; 
            height: 100vh; 
            position: fixed; 
            padding: 20px; 
            box-shadow: 4px 0 15px rgba(255,133,192,0.1); 
            z-index: 100;
        }
        .sidebar h3 { 
            color: var(--pink-accent); 
            text-align: center; 
            margin-bottom: 30px; 
            font-size: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        .sidebar a { 
            display: flex; 
            align-items: center;
            padding: 12px 15px; 
            margin-bottom: 8px; 
            text-decoration: none; 
            color: #777; 
            border-radius: 15px; 
            transition: all 0.3s ease; 
        }
        .sidebar a:hover, .sidebar a.active { 
            background: #fff0f5; 
            color: var(--pink-accent); 
            transform: translateX(5px); 
        }
        .sidebar a i { 
            margin-right: 12px; 
            width: 20px;
            text-align: center;
            font-size: 18px;
            color: var(--pink-accent); 
        }

        /* Main Content Styles */
        .main { 
            margin-left: 280px; 
            padding: 40px; 
            width: calc(100% - 280px); 
            display: flex; 
            flex-direction: column; 
        }
        
        .header-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .container { 
            background: white; 
            padding: 30px; 
            border-radius: 25px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.03); 
        }

        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { 
            background-color: var(--pink-soft); 
            color: var(--pink-accent); 
            padding: 15px; 
            text-align: center;
            border-bottom: 2px solid #ffeef8;
        }
        td { padding: 15px; text-align: center; border-bottom: 1px solid #f9f9f9; }

        .btn-tambah { 
            background: linear-gradient(135deg, #ff9a9e, #fad0c4);
            color: white; 
            padding: 10px 20px; 
            text-decoration: none; 
            border-radius: 12px; 
            font-weight: 600;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 10px rgba(255,154,158,0.3);
        }

        .action-link {
            text-decoration: none;
            font-weight: 600;
            padding: 5px 10px;
            border-radius: 8px;
        }
        .edit { color: #4facfe; }
        .hapus { color: #ff7875; }

        /* Footer Styles */
        footer { 
            margin-top: auto; 
            text-align: center; 
            padding: 30px 0; 
            color: #bbb; 
            font-size: 13px; 
        }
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
    <div class="header-box">
        <div>
            <h2 style="margin:0;">Manajemen User</h2>
            <p style="color: #999; margin:0;">Kelola data pengguna sistem di sini.</p>
        </div>
        <a href="user_tambah.php" class="btn-tambah"><i class="fas fa-plus-circle"></i> Tambah User</a>
    </div>

    <div class="container">
        <table>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Username</th>
                <th>Level</th>
                <th>Aksi</th>
            </tr>
            <?php 
            $no = 1;
            $query = mysqli_query($koneksi, "SELECT * FROM users");
            while($d = mysqli_fetch_array($query)){
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $d['nama']; ?></td>
                    <td><?php echo $d['username']; ?></td>
                    <td>
                        <span style="background:#fff0f5; color:var(--pink-accent); padding:4px 10px; border-radius:8px; font-size:12px; font-weight:600;">
                            <?php echo strtoupper($d['level']); ?>
                        </span>
                    </td>
                    <td>
                        <a href="user_edit.php?id=<?php echo $d['id_user']; ?>" class="action-link edit"><i class="fas fa-edit"></i> Edit</a> | 
                        <a href="user_hapus.php?id=<?php echo $d['id_user']; ?>" class="action-link hapus" onclick="return confirm('Yakin ingin menghapus user ini?')"><i class="fas fa-trash-alt"></i> Hapus</a>
                    </td>
                </tr>
                <?php 
            }
            ?>
        </table>
    </div>

    <footer>
        <p>&copy; <?php echo date('Y'); ?> <span class="footer-name">FIRYAL NABILA SAFITRI</span> | SMKN 3 TELUK KUANTAN</p>
    </footer>
</div>

</body>
</html>