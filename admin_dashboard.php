<?php 
session_start();
include 'koneksi.php';

// Cek login
if($_SESSION['level'] == ""){
    header("location:login.php");
}

// Logika Statistik
$u = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM users");
$total_user = mysqli_fetch_assoc($u)['total'];

$a = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM alat");
$total_alat = mysqli_fetch_assoc($a)['total'];

$p = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM peminjaman WHERE status='Disetujui'");
$pinjam_aktif = mysqli_fetch_assoc($p)['total'];

$m = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM peminjaman WHERE status='Menunggu'");
$perlu_konfirmasi = mysqli_fetch_assoc($m)['total'];

// Statistik Pengembalian
$k = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM peminjaman WHERE status='Dikembalikan'");
$total_kembali = mysqli_fetch_assoc($k)['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - SMK N 3 TELUK KUANTAN</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --biru-body: #e3f2fd;
            --pink-soft: #fbc2eb;
            --biru-soft: #a6c1ee;
            --ungu-soft: #c3a6ff;
            --hijau-soft: #74ebd5;
        }
        body { background: var(--biru-body); font-family: 'Poppins', sans-serif; margin: 0; display: flex; }
        
        /* Sidebar */
        .sidebar { width: 260px; background: white; height: 100vh; position: fixed; padding: 20px; box-shadow: 2px 0 10px rgba(0,0,0,0.05); }
        .sidebar h3 { color: var(--biru-soft); text-align: center; margin-bottom: 30px; }
        .sidebar a { display: block; padding: 12px; margin-bottom: 8px; text-decoration: none; color: #555; border-radius: 10px; transition: 0.3s; }
        .sidebar a:hover { background: var(--biru-body); color: #333; }
        .sidebar a i { margin-right: 10px; width: 20px; }

        /* Main Content */
        .main { margin-left: 300px; padding: 40px; width: calc(100% - 300px); }
        h2 { color: #333; margin-bottom: 30px; }
        
        /* Stats Grid */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 25px; margin-bottom: 40px; }
        .card { padding: 30px; border-radius: 20px; color: white; text-align: center; box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
        .card i { font-size: 40px; margin-bottom: 15px; display: block; }
        
        /* Warna Gradien Kartu */
        .bg-pink { background: linear-gradient(135deg, var(--pink-soft), #eaafc8); }
        .bg-biru { background: linear-gradient(135deg, var(--biru-soft), #8ea6d4); }
        .bg-ungu { background: linear-gradient(135deg, var(--ungu-soft), #a589e6); }
        .bg-hijau { background: linear-gradient(135deg, var(--hijau-soft), #9face6); }
        
        .card h3 { font-size: 32px; margin: 0; }
        .card p { margin: 5px 0 0; font-size: 13px; font-weight: 600; letter-spacing: 1px; }

        /* Container Diagram */
        .chart-container { background: white; padding: 30px; border-radius: 20px; box-shadow: 0 8px 20px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

<div class="sidebar">
    <h3><i class="fas fa-shield-alt"></i> Admin Panel</h3>
    <a href="user_index.php"><i class="fas fa-users"></i> Kelola User</a>
    <a href="alat_index.php"><i class="fas fa-tools"></i> Data Alat</a>
    <a href="peminjaman_index.php"><i class="fas fa-file-signature"></i> Peminjaman</a>
    <a href="pengembalian_index.php"><i class="fas fa-undo"></i> Pengembalian</a>
    <a href="log_aktivitas.php"><i class="fas fa-history"></i> Log Aktivitas</a>
    <a href="laporan_peminjaman.php"><i class="fas fa-print"></i> Cetak Laporan</a>
    <hr>
    <a href="logout.php" style="color: #e74c3c;"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<div class="main">
    <h2>Selamat Datang, Administrator! 👋</h2>
    
    <div class="stats-grid">
        <div class="card bg-pink">
            <i class="fas fa-users"></i>
            <h3><?php echo $total_user; ?></h3>
            <p>TOTAL USER</p>
        </div>
        <div class="card bg-biru">
            <i class="fas fa-tools"></i>
            <h3><?php echo $total_alat; ?></h3>
            <p>TOTAL ALAT</p>
        </div>
        <div class="card bg-ungu">
            <i class="fas fa-hand-holding-usd"></i>
            <h3><?php echo $pinjam_aktif; ?></h3>
            <p>PINJAM AKTIF</p>
        </div>
        <div class="card bg-hijau">
            <i class="fas fa-check-double"></i>
            <h3><?php echo $total_kembali; ?></h3>
            <p>SELESAI KEMBALI</p>
        </div>
    </div>

    <div class="chart-container">
        <h3>Analisis Aktivitas Inventaris</h3>
        <canvas id="myChart" style="max-height: 350px;"></canvas>
    </div>
</div>

<script>
    const ctx = document.getElementById('myChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Total User', 'Total Alat', 'Pinjam Aktif', 'Selesai Kembali', 'Perlu Konfirmasi'],
            datasets: [{
                label: 'Jumlah Data',
                data: [
                    <?php echo $total_user; ?>, 
                    <?php echo $total_alat; ?>, 
                    <?php echo $pinjam_aktif; ?>, 
                    <?php echo $total_kembali; ?>, 
                    <?php echo $perlu_konfirmasi; ?>
                ],
                backgroundColor: ['#fbc2eb', '#a6c1ee', '#c3a6ff', '#74ebd5', '#f1c40f'],
                borderRadius: 10
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });
</script>

</body>
</html>