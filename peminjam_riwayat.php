<?php 
session_start();
include 'koneksi.php';

// Proteksi halaman: Hanya peminjam yang bisa akses
if($_SESSION['level'] != "peminjam"){
    header("location:login.php");
}

$id_user = $_SESSION['id_user'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Pinjaman Miyaw - SMK N 3 TELUK KUANTAN</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600&family=Bubblegum+Sans&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --purple-soft: #f3e5f5;
            --purple-medium: #ce93d8;
            --purple-deep: #ab47bc;
            --pink-accent: #f8bbd0;
        }

        /* KURSOR KUCING IMUT */
        * {
            cursor: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='32' height='32' viewBox='0 0 24 24' fill='%23ab47bc'><path d='M12 2c1.1 0 2 .9 2 2s-.9 2-2 2-2-.9-2-2 .9-2 2-2zm9 7h-6v13h-2v-6h-2v6H9V9H3V7h18v2z'/></svg>"), auto !important;
        }

        body { 
            background: var(--purple-soft); 
            font-family: 'Fredoka', sans-serif; 
            padding: 40px 20px; 
            margin: 0;
            overflow-x: hidden;
            background-image: radial-gradient(var(--purple-medium) 0.5px, transparent 0.5px);
            background-size: 25px 25px;
        }

        /* ELEMEN BERTEBARAN */
        .deco {
            position: fixed; pointer-events: none; z-index: 1; opacity: 0.5; animation: terbang 10s infinite linear;
        }
        @keyframes terbang {
            0% { transform: translateY(110vh) rotate(0deg); }
            100% { transform: translateY(-10vh) rotate(360deg); }
        }

        /* CONTAINER KEPALA KUCING */
        .container { 
            max-width: 900px; 
            margin: 50px auto; 
            background: white; 
            padding: 40px; 
            border-radius: 60px 60px 40px 40px; 
            box-shadow: 0 15px 0px var(--purple-medium); 
            position: relative;
            z-index: 10;
            border: 5px solid white;
        }

        /* Telinga Kucing di Atas Border */
        .container::before, .container::after {
            content: ''; position: absolute; width: 80px; height: 80px;
            background: white; border: 5px solid white;
            top: -45px; border-radius: 50% 50% 10% 10% / 80% 80% 20% 20%;
            box-shadow: 0 -10px 0px -5px var(--purple-medium);
        }
        .container::before { left: 40px; transform: rotate(-15deg); }
        .container::after { right: 40px; transform: rotate(15deg); }

        h2 { 
            font-family: 'Bubblegum Sans', cursive; 
            color: var(--purple-deep); 
            font-size: 32px; 
            margin-top: 10px;
        }

        p { color: #888; font-weight: 600; }

        /* TABEL IMUT */
        table { width: 100%; border-collapse: separate; border-spacing: 0 10px; margin-top: 20px; }
        th { 
            background-color: var(--purple-medium); 
            color: white; 
            padding: 15px; 
            font-family: 'Bubblegum Sans';
            font-size: 18px;
            letter-spacing: 1px;
        }
        th:first-child { border-radius: 20px 0 0 20px; }
        th:last-child { border-radius: 0 20px 20px 0; }

        td { 
            background: #fafafa;
            border: none;
            padding: 15px; 
            text-align: center; 
            color: #555;
            font-weight: 600;
        }
        tr:hover td { background: var(--purple-soft); transform: scale(1.02); transition: 0.3s; }

        /* STATUS BADGE */
        .badge { 
            padding: 8px 15px; 
            border-radius: 20px; 
            font-size: 11px; 
            display: inline-block;
            box-shadow: 0 4px 0px rgba(0,0,0,0.1);
        }
        .status-menunggu { background: #fff9c4; color: #fbc02d; border: 2px solid #fbc02d; }
        .status-disetujui { background: #e1f5fe; color: #03a9f4; border: 2px solid #03a9f4; }
        .status-ditolak { background: #ffebee; color: #ef5350; border: 2px solid #ef5350; }
        .status-dikembalikan { background: #f3e5f5; color: #ab47bc; border: 2px solid #ab47bc; }

        .btn-back { 
            text-decoration: none; 
            color: var(--purple-deep); 
            font-weight: 800; 
            display: inline-block; 
            margin-bottom: 20px;
            padding: 10px 20px;
            background: var(--purple-soft);
            border-radius: 50px;
            transition: 0.3s;
        }
        .btn-back:hover { transform: translateX(-10px); background: var(--purple-medium); color: white; }

        /* KUCING JALAN JALAN */
        .cat-walking {
            position: fixed; bottom: 10px; left: -100px; font-size: 40px;
            animation: jalan 15s linear infinite; z-index: 100;
        }
        @keyframes jalan {
            0% { left: -100px; transform: scaleX(1); }
            50% { left: 100%; transform: scaleX(1); }
            51% { transform: scaleX(-1); }
            100% { left: -100px; transform: scaleX(-1); }
        }
    </style>
</head>
<body>

<script>
    function createDeco() {
        const items = ['💜', '🐾', '✨', '⭐', '☁️'];
        const d = document.createElement('div');
        d.className = 'deco';
        d.innerHTML = items[Math.floor(Math.random() * items.length)];
        d.style.left = Math.random() * 100 + 'vw';
        d.style.fontSize = (Math.random() * 20 + 20) + 'px';
        d.style.animationDuration = (Math.random() * 5 + 5) + 's';
        document.body.appendChild(d);
        setTimeout(() => d.remove(), 10000);
    }
    setInterval(createDeco, 600);
</script>

<div class="cat-walking">🐱🐾</div>

<div class="container">
    <a href="peminjam_dashboard.php" class="btn-back"><i class="fas fa-paw"></i> Kembali ke Dashboard</a>
    <h2>Riwayat Peminjaman Anda ✨</h2>
    <p>Berikut adalah status pengajuan peminjaman alat Anda, Nyaoo! 🐾</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Alat</th>
                <th>Tanggal Pinjam</th>
                <th>Rencana Kembali</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            // Query JOIN tetap sesuai aslinya
            $sql = "SELECT peminjaman.*, alat.nama_alat 
                    FROM peminjaman 
                    JOIN alat ON peminjaman.id_alat = alat.id_alat 
                    WHERE peminjaman.id_user = '$id_user' 
                    ORDER BY id_peminjaman DESC";
            
            $query = mysqli_query($koneksi, $sql);

            if(mysqli_num_rows($query) == 0){
                echo "<tr><td colspan='5'><i>Anda belum pernah meminjam alat, Nyaoo. 😿</i></td></tr>";
            }

            while($d = mysqli_fetch_array($query)){
                $status = strtolower($d['status']);
                $badge_class = "status-" . $status;
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><b style="color: var(--purple-deep);"><?php echo $d['nama_alat']; ?></b></td>
                    <td><?php echo date('d M Y', strtotime($d['tgl_pinjam'])); ?></td>
                    <td><?php echo date('d M Y', strtotime($d['tgl_kembali'])); ?></td>
                    <td>
                        <span class="badge <?php echo $badge_class; ?>">
                            <i class="fas fa-star"></i> <?php echo $d['status']; ?>
                        </span>
                    </td>
                </tr>
                <?php 
            }
            ?>
        </tbody>
    </table>
    
    <div style="text-align: center; margin-top: 30px; font-size: 12px; color: var(--purple-medium);">
        🐾 FIRYAL NABILA SAFITRI | SMKN 3 TELUK KUANTAN 🐾
    </div>
</div>

</body>
</html>