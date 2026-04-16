<?php 
session_start();
include 'koneksi.php';

// Pastikan user sudah login
if(!isset($_SESSION['nama'])){ header("location:login.php"); }

// Ambil nama user yang login untuk tanda tangan
$nama_user_login = $_SESSION['nama'];

// Logika Filter Tanggal
$filter_sql = "";
$tgl_awal = isset($_GET['tgl_awal']) ? $_GET['tgl_awal'] : '';
$tgl_akhir = isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : '';

if(!empty($tgl_awal) && !empty($tgl_akhir)){
    $filter_sql = " WHERE peminjaman.tgl_pinjam BETWEEN '$tgl_awal' AND '$tgl_akhir'";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Peminjaman Alat - Pink Theme</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --pink-primary: #ff85a2;
            --pink-soft: #fce4ec;
            --pink-dark: #f06292;
            --text-color: #4a4a4a;
        }

        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            padding: 30px; 
            color: var(--text-color);
            background-color: #fff;
        }

        /* Desain Header & Logo */
        .header { 
            text-align: center; 
            margin-bottom: 30px; 
            border-bottom: 3px double var(--pink-primary);
            padding-bottom: 20px;
            position: relative;
        }
        
        .logo-placeholder {
            font-size: 50px;
            color: var(--pink-primary);
            margin-bottom: 10px;
        }

        .header h2 { margin: 5px 0; color: var(--pink-dark); letter-spacing: 2px; }
        .header p { margin: 0; font-weight: bold; color: #888; }

        /* Filter Section */
        .filter-section { 
            margin-bottom: 25px; 
            background: var(--pink-soft); 
            padding: 20px; 
            border-radius: 15px; 
            border: 1px solid var(--pink-primary);
        }

        /* Tabel Styling */
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 15px; 
            overflow: hidden;
            border-radius: 10px 10px 0 0;
            border: 1px solid var(--pink-primary);
        }

        th { 
            background-color: var(--pink-primary); 
            color: white; 
            padding: 12px;
            text-transform: uppercase;
            font-size: 13px;
        }

        td { 
            border-bottom: 1px solid var(--pink-soft); 
            padding: 12px; 
            text-align: center; 
            font-size: 13px; 
        }

        tr:nth-child(even) { background-color: #fff9fa; }
        tr:hover { background-color: #fce4ec; }

        /* Button Styling */
        .btn { 
            padding: 10px 20px; 
            cursor: pointer; 
            border: none; 
            border-radius: 25px; 
            text-decoration: none; 
            display: inline-block;
            font-size: 14px;
            transition: 0.3s;
            font-weight: bold;
        }

        .btn-print { background: var(--pink-dark); color: white; margin-bottom: 20px; box-shadow: 0 4px 10px rgba(240, 98, 146, 0.3); }
        .btn-print:hover { background: #e91e63; transform: translateY(-2px); }
        
        .btn-filter { background: #5cace2; color: white; margin-left: 10px; }
        .btn-reset { background: #95a5a6; color: white; }

        input[type="date"] {
            padding: 8px;
            border: 1px solid var(--pink-primary);
            border-radius: 5px;
            outline: none;
        }

        /* Tanda Tangan */
        .signature-wrapper {
            margin-top: 50px; 
            float: right; 
            text-align: center; 
            width: 250px;
        }

        .status-badge {
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 11px;
            background: var(--pink-soft);
            color: var(--pink-dark);
            font-weight: bold;
        }

        @media print { 
            .no-print { display: none; } 
            body { padding: 0; }
            .filter-section { display: none; }
            table { border: 1px solid #000; }
            th { background-color: #ff85a2 !important; -webkit-print-color-adjust: exact; }
        }
    </style>
</head>
<body>

    <div class="header">
        <div class="logo-placeholder">
            <i class="fas fa-tools"></i>
        </div>
        <h2>LAPORAN PEMINJAMAN ALAT</h2>
        <p><i class="fas fa-school"></i> SMK NEGERI 3 TELUK KUANTAN</p>
    </div>

    <div class="filter-section no-print">
        <form method="GET">
            <i class="fas fa-calendar-alt"></i> Dari: 
            <input type="date" name="tgl_awal" value="<?php echo $tgl_awal; ?>">
            &nbsp; <i class="fas fa-calendar-check"></i> Sampai: 
            <input type="date" name="tgl_akhir" value="<?php echo $tgl_akhir; ?>">
            
            <button type="submit" class="btn btn-filter">
                <i class="fas fa-filter"></i> Filter Data
            </button>
            <a href="laporan_peminjaman.php" class="btn btn-reset">
                <i class="fas fa-sync-alt"></i> Reset
            </a>
        </form>
    </div>

    <button class="btn btn-print no-print" onclick="window.print()">
        <i class="fas fa-print"></i> Cetak Laporan / Simpan PDF
    </button>

    <table>
        <thead>
            <tr>
                <th><i class="fas fa-list-ol"></i> No</th>
                <th><i class="fas fa-user"></i> Nama Peminjam</th>
                <th><i class="fas fa-hammer"></i> Nama Alat</th>
                <th><i class="fas fa-calendar-day"></i> Tgl Pinjam</th>
                <th><i class="fas fa-calendar-check"></i> Tgl Kembali</th>
                <th><i class="fas fa-info-circle"></i> Status</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            $sql = "SELECT peminjaman.*, users.nama as nama_peminjam, alat.nama_alat 
                    FROM peminjaman 
                    JOIN users ON peminjaman.id_user = users.id_user 
                    JOIN alat ON peminjaman.id_alat = alat.id_alat 
                    $filter_sql 
                    ORDER BY tgl_pinjam DESC";
            $query = mysqli_query($koneksi, $sql);
            
            while($d = mysqli_fetch_array($query)){
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td style="text-align: left; padding-left: 20px;"><b><?php echo $d['nama_peminjam']; ?></b></td>
                    <td><?php echo $d['nama_alat']; ?></td>
                    <td><?php echo date('d/m/Y', strtotime($d['tgl_pinjam'])); ?></td>
                    <td><?php echo ($d['tgl_kembali'] != '0000-00-00') ? date('d/m/Y', strtotime($d['tgl_kembali'])) : '-'; ?></td>
                    <td><span class="status-badge"><?php echo $d['status']; ?></span></td>
                </tr>
                <?php 
            }
            ?>
        </tbody>
    </table>

    <div class="signature-wrapper">
        <p>Teluk Kuantan, <?php echo date('d F Y'); ?></p>
        <p>Petugas Inventaris,</p>
        <br><br><br>
        <p><b><u><?php echo $nama_user_login; ?></u></b><br>
        <small>ID Petugas: <?php echo session_id(); // Opsional ?></small></p>
    </div>

</body>
</html>