<?php 
include '../koneksi.php'; 

// 1. Ambil ID Nota dari URL dengan filter ketat
if (isset($_GET['id'])) {
    $nota_id = mysqli_real_escape_string($conn, $_GET['id']);
    
    // Query ambil data nota join petugas
    $query_nota = mysqli_query($conn, "SELECT n.*, p.nama_petugas 
                                       FROM nota n 
                                       LEFT JOIN petugas p ON n.id_petugas = p.id_petugas 
                                       WHERE n.nota_number = '$nota_id'");
    $data_nota = mysqli_fetch_array($query_nota);

    if (!$data_nota) {
        echo "<script>alert('Nota Tidak Ditemukan!'); window.location='notalihat.php';</script>";
        exit;
    }
} else {
    header("Location: notalihat.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Nota #<?= $nota_id ?> - Kebon Sirih System</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --bg-body: #fdfaf3; --bg-sidebar: #2d241e; --bg-card: #ffffff;
            --accent: #f97316; --warm-red: #8b1a1a; --text-main: #1c1917;
            --text-muted: #78716c; --border: #e7e2d8;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background-color: var(--bg-body); color: var(--text-main); display: flex; }

        /* SIDEBAR */
        .sidebar { width: 290px; background: var(--bg-sidebar); padding: 30px 20px; position: fixed; height: 100vh; z-index: 100; box-shadow: 5px 0 20px rgba(0,0,0,0.15); }
        .sidebar-brand-img { width: 100%; height: 73px; border-radius: 20px; object-fit: cover; margin-bottom: 25px; border: 2px solid var(--accent); background: #fff; }
        .menu-list a { display: flex; align-items: center; color: #a8a29e; text-decoration: none; padding: 16px 20px; margin-bottom: 8px; border-radius: 14px; transition: 0.3s; font-weight: 600; }
        .menu-list a:hover, .menu-list a.active { background: var(--accent); color: #fff; }
        .logout-link { margin-top: auto; color: #fff !important; text-align: center; text-decoration: none; padding: 15px; border-radius: 12px; background: #991b1b; font-weight: 700; }

        /* MAIN CONTENT */
        .main-content { flex: 1; margin-left: 290px; padding: 45px; }
        .hero-banner { width: 100%; height: 160px; background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://asset.kompas.com/crops/dX69KC8EfuV-5VDiDFlSjR4CQgI=/0x346:1000x1013/1200x800/data/photo/2020/04/03/5e863ae043415.jpg'); background-size: cover; border-radius: 25px; margin-bottom: 40px; display: flex; flex-direction: column; justify-content: center; padding: 0 40px; color: #fff; }

        /* HEADER & INFO */
        .header-flex { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; border-bottom: 2px solid var(--border); padding-bottom: 20px; }
        .info-nota-header { display: flex; gap: 40px; }
        .info-item label { display: block; font-size: 11px; text-transform: uppercase; color: var(--text-muted); font-weight: 800; margin-bottom: 5px; }
        .info-item span { font-size: 16px; font-weight: 800; color: var(--bg-sidebar); }

        /* TABLE & BUTTONS */
        .table-container { background: var(--bg-card); border-radius: 20px; padding: 30px; border: 1px solid var(--border); box-shadow: 0 6px 0px #e2ddd5; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px; color: var(--text-muted); font-size: 12px; text-transform: uppercase; border-bottom: 2px solid var(--bg-body); }
        td { padding: 15px; border-bottom: 1px solid var(--border); font-weight: 600; }
        .btn-action { padding: 8px 12px; border-radius: 8px; text-decoration: none; font-size: 14px; margin-right: 5px; }
        .btn-edit { background: #fef3c7; color: #d97706; }
        .btn-hapus { background: #fee2e2; color: #dc2626; }
        .total-section { margin-top: 25px; display: flex; justify-content: flex-end; align-items: center; gap: 20px; border-top: 2px dashed var(--border); padding-top: 20px; }
    </style>
</head>
<body>

<nav class="sidebar">
    <img src="../Screenshot.png" class="sidebar-brand-img" alt="Branding">
    <div class="menu-list">
        <a href="../dashboard.php"><i class="fa-solid fa-house-chimney" style="margin-right:12px;"></i> Dashboard</a>
        <a href="../petugas/petugaslihat.php"><i class="fa-solid fa-users" style="margin-right:12px;"></i> Petugas</a>
        <a href="../menu/menulihat.php"><i class="fa-solid fa-utensils" style="margin-right:12px;"></i> Menu</a>
        <a href="notalihat.php" class="active"><i class="fa-solid fa-receipt" style="margin-right:12px;"></i> Nota</a>
    </div>
    <a href="../logout.php" class="logout-link" onclick="return confirm('Yakin ingin keluar?')">KELUAR</a>
</nav>

<main class="main-content">
    <div class="hero-banner">
        <h1 style="font-size: 28px;">Detail Transaksi</h1>
        <p style="opacity: 0.8;">Manajemen rincian menu dan total pembayaran</p>
    </div>

    <div class="header-flex">
        <div class="info-nota-header">
            <div class="info-item"><label>Nomor Nota</label><span>#<?= $nota_id ?></span></div>
            <div class="info-item"><label>Tanggal</label><span><?= date('d M Y', strtotime($data_nota['tanggal'])) ?></span></div>
            <div class="info-item"><label>Kasir</label><span><?= $data_nota['nama_petugas'] ?? 'Admin' ?></span></div>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="notacetak.php?id=<?= $nota_id ?>" target="_blank" style="background:#2d241e; color:#fff; padding:12px 20px; border-radius:12px; text-decoration:none; font-weight:700;">
                <i class="fa-solid fa-print"></i> Cetak Struk
            </a>
            <a href="notadetailtambah.php?nota_no=<?= $nota_id ?>" style="background:var(--accent); color:#fff; padding:12px 20px; border-radius:12px; text-decoration:none; font-weight:700;">
                <i class="fa-solid fa-plus"></i> Tambah Menu
            </a>
        </div>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr><th>No</th><th>Nama Menu</th><th>Harga</th><th>Qty</th><th>Subtotal</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                $query_detail = mysqli_query($conn, "SELECT dn.*, m.nama_menu, m.harga_menu FROM detail_nota dn JOIN menu m ON dn.id_menu = m.id_menu WHERE dn.nota_number = '$nota_id'");
                while($item = mysqli_fetch_array($query_detail)): 
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $item['nama_menu'] ?></td>
                    <td>Rp <?= number_format($item['harga_menu'], 0, ',', '.') ?></td>
                    <td><?= $item['banyaknya'] ?></td>
                    <td style="color:var(--accent); font-weight:800;">Rp <?= number_format($item['jumlah_harga'], 0, ',', '.') ?></td>
                    <td>
                        <a href="notadetailubah.php?nota_no=<?= $item['nota_number'] ?>&id_menu=<?= $item['id_menu'] ?>" class="btn-action btn-edit"><i class="fa-solid fa-pen"></i></a>
                        <a href="notadetailhapus.php?nota_no=<?= $item['nota_number'] ?>&id_menu=<?= $item['id_menu'] ?>" class="btn-action btn-hapus" onclick="return confirm('Hapus item ini?')"><i class="fa-solid fa-trash"></i></a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <div class="total-section">
            <span style="font-weight:700; color:var(--text-muted);">TOTAL PEMBAYARAN:</span>
            <span style="font-size: 28px; font-weight: 800; color:var(--warm-red);">Rp <?= number_format($data_nota['jumlah_total'], 0, ',', '.') ?></span>
        </div>
    </div>
</main>

</body>
</html>