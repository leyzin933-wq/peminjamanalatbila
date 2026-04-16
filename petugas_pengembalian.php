<?php 
session_start();
include 'koneksi.php';

if($_SESSION['level'] != "petugas"){
    header("location:login.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Pengembalian - SMK N 3 TELUK KUANTAN</title>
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
        
        a, button, .btn-kembali {
            cursor: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='32' height='32' viewBox='0 0 24 24' fill='%234682B4' stroke='white' stroke-width='2'><path d='M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z'/></svg>"), pointer !important;
        }

        body { 
            background: #f0f7ff; 
            font-family: 'Poppins', sans-serif; 
            margin: 0; 
            display: flex;
            overflow-x: hidden;
        }

        /* --- ANIMASI ICON DI DEPAN (OVERLAY) --- */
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
            filter: drop-shadow(0 0 5px rgba(255, 255, 255, 0.9));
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
        .sidebar-brand span { 
            font-family: 'Bubblegum Sans', cursive; font-size: 18px; 
            color: var(--biru-gelap); line-height: 1.2;
        }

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
        
        .sidebar-menu a:hover:not(.menu-active) { 
            background: var(--biru-muda); transform: translateX(10px); 
        }

        /* --- MAIN CONTENT --- */
        .main-content {
            margin-left: 280px; padding: 40px;
            width: calc(100% - 280px); min-height: 100vh;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 35px;
            padding: 40px;
            box-shadow: 0 15px 45px rgba(162, 210, 255, 0.15);
            border: 2px solid white;
        }

        h2 { font-family: 'Bubblegum Sans', cursive; color: var(--biru-gelap); font-size: 32px; margin-top: 0; }

        /* --- TABEL --- */
        table { width: 100%; border-collapse: separate; border-spacing: 0 10px; margin-top: 20px; }
        th { 
            background: transparent; color: var(--biru-gelap); 
            padding: 15px; font-family: 'Bubblegum Sans', cursive; font-size: 18px;
            border-bottom: 3px dotted var(--biru-utama);
        }
        td { background: white; padding: 15px; transition: 0.3s; }
        tr td:first-child { border-radius: 20px 0 0 20px; }
        tr td:last-child { border-radius: 0 20px 20px 0; }
        tr:hover td { background: #f0faff; transform: scale(1.01); }

        /* --- TOMBOL --- */
        .btn-kembali { 
            background: linear-gradient(135deg, #2ecc71, #27ae60);
            color: white; padding: 10px 20px; text-decoration: none; 
            border-radius: 50px; font-size: 12px; font-weight: bold; 
            display: inline-block; transition: 0.3s;
            box-shadow: 0 4px 12px rgba(46, 204, 113, 0.3);
        }
        .btn-kembali:hover { transform: translateY(-3px) scale(1.05); box-shadow: 0 6px 15px rgba(46, 204, 113, 0.4); }

        footer { text-align: center; padding: 30px; color: #888; font-size: 13px; }
    </style>
</head>
<body>

    <div class="area-animasi">
        <i class="fas fa-star icon-imut" style="left: 15%; animation-delay: 1s;"></i>
        <i class="fas fa-heart icon-imut" style="left: 35%; color: #ffb7c5; animation-duration: 12s;"></i>
        <i class="fas fa-ice-cream icon-imut" style="left: 55%; animation-delay: 2s;"></i>
        <i class="fas fa-cat icon-imut" style="left: 75%; animation-duration: 18s;"></i>
        <i class="fas fa-snowflake icon-imut" style="left: 90%; animation-delay: 4s;"></i>
    </div>

    <div class="sidebar">
        <div class="sidebar-brand">
            <img src="logo_smk.png.png" alt="Logo">
            <span>SMK NEGERI 3<br>TELUK KUANTAN</span>
        </div>
        <ul class="sidebar-menu">
            <li><a href="petugas_dashboard.php"><i class="fas fa-ghost"></i> Dashboard</a></li>
            <li><a href="petugas_alat_index.php"><i class="fas fa-toolbox"></i> Data Alat</a></li>
            <li><a href="petugas_peminjaman.php"><i class="fas fa-wand-sparkles"></i> Peminjaman</a></li>
            <li><a href="#" class="menu-active"><i class="fas fa-box-heart"></i> Pengembalian</a></li>
            <li><a href="petugas_laporan.php"><i class="fas fa-cloud-download-alt"></i> Cetak Laporan</a></li>
            <li style="margin-top: auto;">
                <a href="logout.php" style="color: #ff7675;" onclick="return confirm('Keluar?')">
                    <i class="fas fa-door-open"></i> Logout
                </a>
            </li>
        </ul>
    </div>

    <div class="main-content">
        <div class="glass-card">
            <h2><i class="fas fa-undo-alt" style="color: var(--biru-utama);"></i> Kelola Pengembalian</h2>
            <p style="color: #888;">Daftar alat yang sedang dipinjam dan menunggu kepulangan ✨</p>

            <table>
                <tr>
                    <th>No</th>
                    <th>Peminjam</th>
                    <th>Nama Alat</th>
                    <th>Tgl Pinjam</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
                <?php 
                $no = 1;
                $sql = "SELECT peminjaman.*, users.nama, alat.nama_alat 
                        FROM peminjaman 
                        JOIN users ON peminjaman.id_user = users.id_user 
                        JOIN alat ON peminjaman.id_alat = alat.id_alat 
                        WHERE status='Disetujui' 
                        ORDER BY id_peminjaman DESC";
                $query = mysqli_query($koneksi, $sql);

                if(mysqli_num_rows($query) == 0){
                    echo "<tr><td colspan='6' align='center'><i>Yey! Semua alat sudah dikembalikan ke rumahnya. ✨</i></td></tr>";
                }

                while($d = mysqli_fetch_array($query)){
                    ?>
                    <tr>
                        <td align="center"><b><?php echo $no++; ?></b></td>
                        <td><i class="fas fa-user-tag" style="color: var(--biru-utama);"></i> <?php echo $d['nama']; ?></td>
                        <td><i class="fas fa-star" style="color: #ffeb3b; font-size: 10px;"></i> <?php echo $d['nama_alat']; ?></td>
                        <td align="center"><?php echo $d['tgl_pinjam']; ?></td>
                        <td align="center"><span style="color: #2ecc71; font-weight: 800; font-size: 13px;"><i class="fas fa-running"></i> <?php echo $d['status']; ?></span></td>
                        <td align="center">
                            <a href="petugas_proses_kembali.php?id=<?php echo $d['id_peminjaman']; ?>" 
                               class="btn-kembali" onclick="return confirm('Apakah alat ini sudah benar-benar kembali?')">Proses Kembali</a>
                        </td>
                    </tr>
                    <?php 
                }
                ?>
            </table>
        </div>

        <footer>
            <p>&copy; <?php echo date('Y'); ?> <span style="font-weight: 800; color: var(--biru-gelap);">FIRYAL NABILA SAFITRI</span> <br> ❄️ SMKN 3 TELUK KUANTAN ❄️</p>
        </footer>
    </div>

</body>
</html>