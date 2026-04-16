<?php 
session_start();
include 'koneksi.php';

// Proteksi halaman petugas
if($_SESSION['level'] != "petugas"){
    header("location:login.php");
}

// Menangkap data filter tanggal dari form
$tgl_mulai = isset($_GET['tgl_mulai']) ? $_GET['tgl_mulai'] : "";
$tgl_selesai = isset($_GET['tgl_selesai']) ? $_GET['tgl_selesai'] : "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Peminjaman - SMK N 3 TELUK KUANTAN</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&family=Bubblegum+Sans&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --biru-utama: #a2d2ff;
            --biru-muda: #eef5ff;
            --biru-gelap: #4682B4;
            --sidebar-bg: #ffffff;
            --text-dark: #5a5a5a;
        }

        /* --- KURSOR IMUT SVG --- */
        * {
            cursor: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='32' height='32' viewBox='0 0 24 24' fill='%23a2d2ff' stroke='white' stroke-width='2'><path d='M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z'/></svg>"), auto !important;
        }
        
        a, button, input, .btn {
            cursor: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='32' height='32' viewBox='0 0 24 24' fill='%234682B4' stroke='white' stroke-width='2'><path d='M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z'/></svg>"), pointer !important;
        }

        body { 
            background: #f0f7ff; 
            font-family: 'Poppins', sans-serif; 
            margin: 0; 
            display: flex;
            overflow-x: hidden;
        }

        /* --- ANIMASI ICON --- */
        .area-animasi {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            z-index: 99999;
            overflow: hidden;
            pointer-events: none;
        }

        .icon-imut {
            position: absolute;
            display: block;
            color: rgba(162, 210, 255, 0.6);
            bottom: -150px;
            animation: bertebaran 15s linear infinite;
        }

        @keyframes bertebaran {
            0% { transform: translateY(0) rotate(0deg) scale(0.5); opacity: 0; }
            20% { opacity: 0.8; }
            100% { transform: translateY(-1200px) rotate(720deg) scale(1.5); opacity: 0; }
        }

        /* --- SIDEBAR --- */
        .sidebar {
            width: 260px;
            background: var(--sidebar-bg);
            height: 100vh;
            position: fixed;
            box-shadow: 4px 0 25px rgba(162, 210, 255, 0.2);
            display: flex; flex-direction: column; padding: 20px; z-index: 10000;
        }

        .sidebar-brand {
            display: flex; align-items: center; gap: 10px; margin-bottom: 30px; padding: 10px;
        }
        .sidebar-brand img { width: 45px; filter: drop-shadow(0 0 5px var(--biru-utama)); }
        .sidebar-brand span { font-family: 'Bubblegum Sans', cursive; font-size: 18px; color: var(--biru-gelap); }

        .sidebar-menu { list-style: none; padding: 0; margin: 0; }
        .sidebar-menu a {
            display: flex; align-items: center; gap: 12px; padding: 14px 18px;
            text-decoration: none; color: var(--text-dark); border-radius: 20px;
            transition: 0.4s; font-size: 14px;
        }
        
        .menu-active { 
            background: linear-gradient(135deg, var(--biru-utama), #bde0fe); 
            color: white !important; font-weight: 600;
            box-shadow: 0 5px 15px rgba(162, 210, 255, 0.4);
        }

        /* --- MAIN CONTENT --- */
        .main-content {
            margin-left: 280px; padding: 40px;
            width: calc(100% - 280px); min-height: 100vh;
        }

        .glass-card {
            background: white;
            border-radius: 35px;
            padding: 40px;
            box-shadow: 0 15px 45px rgba(162, 210, 255, 0.15);
            border: 2px solid white;
        }

        .filter-box {
            background: var(--biru-muda);
            padding: 20px;
            border-radius: 20px;
            margin-bottom: 30px;
            border: 2px dashed var(--biru-utama);
        }

        input[type="date"] {
            padding: 8px 12px;
            border-radius: 10px;
            border: 1px solid var(--biru-utama);
            font-family: 'Poppins', sans-serif;
            color: var(--biru-gelap);
        }

        /* --- TABEL --- */
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: var(--biru-muda); color: var(--biru-gelap); padding: 12px; border: 1px solid #ddd; }
        td { padding: 10px; border: 1px solid #ddd; text-align: center; }

        /* --- BUTTONS --- */
        .btn { 
            padding: 10px 20px; border-radius: 50px; font-weight: 600; 
            border: none; transition: 0.3s; text-decoration: none; display: inline-block;
        }
        .btn-filter { background: var(--biru-gelap); color: white; }
        .btn-print { background: #2ecc71; color: white; }
        .btn:hover { transform: translateY(-3px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }

        /* --- PRINT SETTINGS --- */
        @media print {
            .no-print, .sidebar, .area-animasi { display: none !important; }
            .main-content { margin-left: 0; width: 100%; padding: 0; }
            .glass-card { box-shadow: none; border: none; }
            body { background: white; }
        }
    </style>
</head>
<body>

    <div class="area-animasi no-print">
        <i class="fas fa-star icon-imut" style="left: 10%; animation-delay: 1s;"></i>
        <i class="fas fa-heart icon-imut" style="left: 30%; color: #ffb7c5; animation-duration: 12s;"></i>
        <i class="fas fa-print icon-imut" style="left: 50%; animation-delay: 2s;"></i>
        <i class="fas fa-cloud icon-imut" style="left: 70%; animation-duration: 18s;"></i>
        <i class="fas fa-sparkles icon-imut" style="left: 90%; animation-delay: 3s;"></i>
    </div>

    <div class="sidebar no-print">
        <div class="sidebar-brand">
            <img src="logo_smk.png.png" alt="Logo">
            <span>SMK NEGERI 3<br>TELUK KUANTAN</span>
        </div>
        <ul class="sidebar-menu">
            <li><a href="petugas_dashboard.php"><i class="fas fa-ghost"></i> Dashboard</a></li>
            <li><a href="petugas_alat_index.php"><i class="fas fa-toolbox"></i> Data Alat</a></li>
            <li><a href="petugas_peminjaman.php"><i class="fas fa-wand-sparkles"></i> Peminjaman</a></li>
            <li><a href="petugas_pengembalian.php"><i class="fas fa-box-heart"></i> Pengembalian</a></li>
            <li><a href="#" class="menu-active"><i class="fas fa-cloud-download-alt"></i> Cetak Laporan</a></li>
            <li style="margin-top: auto;">
                <a href="logout.php" style="color: #ff7675;" onclick="return confirm('Keluar?')">
                    <i class="fas fa-door-open"></i> Logout
                </a>
            </li>
        </ul>
    </div>

    <div class="main-content">
        <div class="glass-card">
            <div style="text-align: center; border-bottom: 3px double #333; padding-bottom: 10px; margin-bottom: 20px;">
                <h2 style="margin:0; font-family: 'Bubblegum Sans', cursive; color: var(--biru-gelap);">LAPORAN RIWAYAT PEMINJAMAN ALAT</h2>
                <h3 style="margin:5px 0;">SMK NEGERI 3 TELUK KUANTAN</h3>
                <?php if($tgl_mulai != "" && $tgl_selesai != ""): ?>
                    <p style="margin: 5px 0;">Periode: <b><?php echo date('d/m/Y', strtotime($tgl_mulai)); ?></b> s/d <b><?php echo date('d/m/Y', strtotime($tgl_selesai)); ?></b></p>
                <?php endif; ?>
                <small>Dicetak oleh: <?php echo $_SESSION['nama']; ?> ✨</small>
            </div>

            <div class="filter-box no-print">
                <form method="GET" action="">
                    <label><b>Dari:</b> </label>
                    <input type="date" name="tgl_mulai" value="<?php echo $tgl_mulai; ?>" required>
                    <label> <b>Sampai:</b> </label>
                    <input type="date" name="tgl_selesai" value="<?php echo $tgl_selesai; ?>" required>
                    
                    <button type="submit" class="btn btn-filter">🔍 Filter Data</button>
                    <a href="petugas_laporan.php" class="btn" style="background:#ddd; color: #555;">Reset</a>
                    
                    <?php if($tgl_mulai != ""): ?>
                        <button onclick="window.print()" class="btn btn-print">🖨️ Cetak Laporan</button>
                    <?php endif; ?>
                </form>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Peminjam</th>
                        <th>Nama Alat</th>
                        <th>Tgl Pinjam</th>
                        <th>Tgl Kembali</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    if($tgl_mulai != "" && $tgl_selesai != ""){
                        $sql = "SELECT peminjaman.*, users.nama, alat.nama_alat 
                                FROM peminjaman 
                                JOIN users ON peminjaman.id_user = users.id_user 
                                JOIN alat ON peminjaman.id_alat = alat.id_alat 
                                WHERE tgl_pinjam BETWEEN '$tgl_mulai' AND '$tgl_selesai'
                                ORDER BY tgl_pinjam DESC";
                    } else {
                        echo "<tr><td colspan='6' style='padding: 20px; color: #888;'>Silakan pilih rentang tanggal untuk memunculkan data imutnya! ✨</td></tr>";
                        $sql = ""; 
                    }

                    if($sql != ""){
                        $query = mysqli_query($koneksi, $sql);
                        if(mysqli_num_rows($query) == 0){
                            echo "<tr><td colspan='6'>Tidak ada data ditemukan pada periode ini. ❄️</td></tr>";
                        }
                        while($d = mysqli_fetch_array($query)){
                            ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td style="text-align: left; padding-left: 15px;"><?php echo $d['nama']; ?></td>
                                <td style="text-align: left; padding-left: 15px;"><?php echo $d['nama_alat']; ?></td>
                                <td><?php echo date('d-m-Y', strtotime($d['tgl_pinjam'])); ?></td>
                                <td><?php echo ($d['tgl_kembali'] != "0000-00-00" && $d['tgl_kembali'] != "") ? date('d-m-Y', strtotime($d['tgl_kembali'])) : "-"; ?></td>
                                <td><b><?php echo strtoupper($d['status']); ?></b></td>
                            </tr>
                            <?php 
                        }
                    }
                    ?>
                </tbody>
            </table>

            <div style="margin-top: 50px; text-align: right; font-size: 14px;">
                <p>Teluk Kuantan, <?php echo date('d F Y'); ?></p>
                <br><br><br>
                <p><b>( <?php echo $_SESSION['nama']; ?> )</b></p>
                <p>Petugas Inventaris</p>
            </div>
        </div>

        <footer class="no-print" style="text-align: center; padding: 20px; color: #888;">
            <p>&copy; <?php echo date('Y'); ?> <span style="font-weight: 800; color: var(--biru-gelap);">FIRYAL NABILA SAFITRI</span> <br> ❄️ SMKN 3 TELUK KUANTAN ❄️</p>
        </footer>
    </div>

</body>
</html>