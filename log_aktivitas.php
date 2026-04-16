<?php 
session_start();
include 'koneksi.php';
if($_SESSION['level'] != "admin"){ header("location:login.php"); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Log Aktivitas Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --pink-soft: #FFC0CB;
            --pink-bright: #FF69B4;
            --blue-light: #f0f8ff;
            --sidebar-width: 250px;
        }

        body { 
            background: var(--blue-light); 
            font-family: 'Poppins', sans-serif; 
            margin: 0;
            display: flex;
        }

        /* Sidebar Style */
        .sidebar {
            width: var(--sidebar-width);
            background: white;
            height: 100vh;
            position: fixed;
            border-right: 3px solid var(--pink-soft);
            display: flex;
            flex-direction: column;
            padding: 20px 0;
            box-shadow: 4px 0 10px rgba(0,0,0,0.05);
            z-index: 1000;
        }

        .sidebar-header {
            text-align: center;
            padding-bottom: 20px;
            border-bottom: 2px dashed var(--pink-soft);
            margin-bottom: 20px;
        }

        .sidebar-header h2 {
            font-size: 18px;
            color: var(--pink-bright);
            margin: 0;
        }

        .menu-item {
            padding: 12px 25px;
            text-decoration: none;
            color: #666;
            display: flex;
            align-items: center;
            transition: 0.3s;
            font-size: 14px;
            font-weight: 500;
        }

        .menu-item i {
            margin-right: 15px;
            font-size: 18px;
            color: var(--pink-bright);
        }

        .menu-item:hover {
            background: var(--pink-soft);
            color: white;
        }

        .menu-item.active {
            background: var(--pink-bright);
            color: white;
        }

        .menu-item.active i {
            color: white;
        }

        /* Main Content Style */
        .main-content {
            margin-left: var(--sidebar-width);
            flex-grow: 1;
            padding: 40px;
            display: flex;
            justify-content: center;
        }

        .container { 
            background: white; 
            padding: 30px; 
            border-radius: 20px; 
            box-shadow: 0 5px 25px rgba(255, 105, 180, 0.1); 
            width: 100%;
            max-width: 1100px;
            border: 2px solid var(--pink-soft);
        }

        h2.title { 
            color: var(--pink-bright); 
            margin-top: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 20px; 
            border-radius: 10px;
            overflow: hidden;
        }

        th { 
            background-color: var(--pink-soft); 
            color: #333; 
            padding: 15px; 
            border-bottom: 2px solid var(--pink-bright);
        }

        td { 
            border-bottom: 1px solid #ffe4e1; 
            padding: 12px; 
            font-size: 14px; 
        }

        tr:hover {
            background-color: #fffafb;
        }

        .waktu { 
            color: #888; 
            font-style: italic; 
            font-size: 12px; 
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 12px;
            color: #aaa;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header">
        <h2><i class="fas fa-cat"></i> Admin Panel</h2>
    </div>
    
    <a href="admin_dashboard.php" class="menu-item">
        <i class="fas fa-home"></i> Dashboard
    </a>
    <a href="user_index.php" class="menu-item">
        <i class="fas fa-users"></i> Manajemen User
    </a>
    <a href="alat_index.php" class="menu-item">
        <i class="fas fa-tools"></i> Data Alat
    </a>
    <a href="kategori_index.php" class="menu-item">
        <i class="fas fa-tags"></i> Kategori
    </a>
    <a href="peminjaman_index.php" class="menu-item">
        <i class="fas fa-hand-holding-heart"></i> Peminjaman
    </a>
    <a href="pengembalian_index.php" class="menu-item">
        <i class="fas fa-history"></i> Pengembalian
    </a>
    <a href="log_aktivitas.php" class="menu-item active">
        <i class="fas fa-clipboard-list"></i> Log Aktivitas
    </a>
    <a href="logout.php" class="menu-item" style="margin-top: auto; border-top: 1px solid #eee;">
        <i class="fas fa-power-off"></i> Keluar
    </a>
</div>

<div class="main-content">
    <div class="container">
        <h2 class="title">
            <i class="fas fa-ribbon"></i> Catatan Aktivitas Sistem <i class="fas fa-spa"></i>
        </h2>
        
        <table>
            <tr>
                <th>No</th>
                <th>User</th>
                <th>Aktivitas</th>
                <th>Waktu</th>
            </tr>
            <?php 
            $no = 1;
            // QUERY TETAP SAMA SEPERTI ASLINYA
            $sql = "SELECT log_aktivitas.*, users.nama FROM log_aktivitas 
                    JOIN users ON log_aktivitas.id_user = users.id_user 
                    ORDER BY waktu DESC";
            $query = mysqli_query($koneksi, $sql);
            while($d = mysqli_fetch_array($query)){
                ?>
                <tr>
                    <td align="center"><?php echo $no++; ?></td>
                    <td><b><?php echo $d['nama']; ?></b></td>
                    <td><?php echo $d['aktivitas']; ?></td>
                    <td class="waktu"><?php echo $d['waktu']; ?></td>
                </tr>
                <?php 
            }
            ?>
        </table>

        <div class="footer">
            &copy; <?php echo date('Y'); ?> FIRYAL NABILA SAFITRI | SMKN 3 TELUK KUANTAN
        </div>
    </div>
</div>

</body>
</html>