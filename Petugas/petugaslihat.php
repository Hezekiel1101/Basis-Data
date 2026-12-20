<?php 
include '../koneksi.php'; 

// Query mengambil data dari tabel 'petugas' sesuai database kebonsirih.sql
$query = mysqli_query($conn, "SELECT id_petugas, nama_petugas FROM petugas");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Petugas - Kebon Sirih System</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --bg-body: #fdfaf3; 
            --bg-sidebar: #2d241e; 
            --bg-card: #ffffff;
            --accent: #f97316; 
            --warm-red: #8b1a1a; 
            --text-main: #1c1917;
            --text-muted: #78716c;
            --border: #e7e2d8;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        
        body { 
            background-color: var(--bg-body);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
        }

        /* SIDEBAR */
        .sidebar {
            width: 290px; background: var(--bg-sidebar); padding: 30px 20px;
            position: fixed; height: 100vh; display: flex; flex-direction: column;
            z-index: 100; box-shadow: 5px 0 20px rgba(0,0,0,0.15);
        }

        .sidebar-brand-img {
            width: 100%; height: 73px; border-radius: 20px; object-fit: cover; 
            margin-bottom: 15px; border: 2px solid var(--accent); background: #fff;
        }

        .menu-list a {
            display: flex; align-items: center; color: #a8a29e; text-decoration: none;
            padding: 16px 20px; margin-bottom: 8px; border-radius: 14px; transition: 0.3s;
            font-weight: 600;
        }

        .menu-list a i { margin-right: 12px; width: 20px; text-align: center; }
        .menu-list a:hover { background: rgba(255,255,255,0.05); color: #fff; }
        .menu-list a.active { background: var(--accent); color: #fff; }

        /* MAIN CONTENT */
        .main-content { flex: 1; margin-left: 290px; padding: 45px; }

        /* HERO BANNER */
        .hero-banner {
            width: 100%; height: 180px;
            background: linear-gradient(to right, rgba(0,0,0,0.7), rgba(0,0,0,0.2)), 
                        url('https://asset.kompas.com/crops/dX69KC8EfuV-5VDiDFlSjR4CQgI=/0x346:1000x1013/1200x800/data/photo/2020/04/03/5e863ae043415.jpg');
            background-size: cover; background-position: center;
            border-radius: 25px; margin-bottom: 40px;
            display: flex; align-items: center; padding: 0 40px; color: #fff;
        }

        .header-flex {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 30px; padding-bottom: 15px; border-bottom: 2px solid var(--border);
        }
        .header-flex h1 { font-size: 28px; font-weight: 800; color: var(--warm-red); }

        .btn-tambah {
            background: var(--accent); color: #fff; text-decoration: none;
            padding: 12px 24px; border-radius: 12px; font-weight: 700;
            display: inline-flex; align-items: center; gap: 8px; transition: 0.3s;
        }
        .btn-tambah:hover { background: var(--warm-red); transform: translateY(-2px); }

        /* TABLE STYLE */
        .table-container {
            background: var(--bg-card); border-radius: 20px; padding: 20px;
            border: 1px solid var(--border); box-shadow: 0 6px 0px #e2ddd5;
        }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { 
            text-align: left; padding: 15px; color: var(--text-muted); 
            font-size: 13px; text-transform: uppercase; letter-spacing: 1px;
            border-bottom: 2px solid var(--bg-body);
        }
        td { padding: 15px; border-bottom: 1px solid var(--border); font-size: 15px; font-weight: 600; }
        
        tr:hover { background-color: var(--bg-body); }

        .badge-id {
            background: var(--bg-body); color: var(--accent);
            padding: 4px 10px; border-radius: 8px; font-weight: 800; font-size: 12px;
        }

        .btn-action {
            padding: 8px 12px; border-radius: 8px; text-decoration: none; 
            font-size: 14px; margin-right: 5px; transition: 0.2s; font-weight: 700;
            display: inline-flex; align-items: center; gap: 5px;
        }
        /* Style tombol Edit sesuai gambar (Kuning-Orens) */
        .btn-edit { background: #fef3c7; color: #d97706; border: 1px solid #fde68a; }
        .btn-edit:hover { background: #fde68a; }

        /* Style tombol Hapus sesuai gambar (Pink-Merah) */
        .btn-hapus { background: #fee2e2; color: #dc2626; border: 1px solid #fecaca; }
        .btn-hapus:hover { background: #fecaca; }

        .logout-link { 
            margin-top: auto; color: #fff !important; font-weight: 700; 
            text-align: center; text-decoration: none; padding: 15px; 
            border-radius: 12px; background: #991b1b; 
        }
    </style>
</head>
<body>

<nav class="sidebar">
    <img src="../Screenshot.png" class="sidebar-brand-img" alt="Branding">
    
    <div class="menu-list">
        <a href="../dashboard.php"><i class="fa-solid fa-house-chimney"></i> Dashboard</a>
        <a href="petugaslihat.php" class="active"><i class="fa-solid fa-users"></i> Petugas</a>
        <a href="../Menu/menulihat.php"><i class="fa-solid fa-utensils"></i> Menu</a>
        <a href="../Nota/notalihat.php"><i class="fa-solid fa-receipt"></i> Nota</a>
    </div>

    <a href="../logout.php" class="logout-link" onclick="return confirm('Sudah selesai?')">KELUAR</a>
</nav>

<main class="main-content">
    <div class="hero-banner">
        <div class="hero-text">
            <h1 style="font-size: 32px; font-weight: 800;">Manajemen Petugas</h1>
            <p style="font-size: 16px; opacity: 0.9;">Data petugas</p>
        </div>
    </div>

    <div class="header-flex">
        <h1>Daftar Petugas</h1>
        <a href="petugastambah.php" class="btn-tambah">
            <i class="fa-solid fa-plus"></i> Tambah Petugas
        </a>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th style="width: 20%;">ID Petugas</th>
                    <th style="width: 50%;">Nama Petugas</th>
                    <th style="text-align: center; width: 30%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($query)): ?>
                <tr>
                    <td><span class="badge-id">P <?= $row['id_petugas']; ?></span></td>
                    <td><?= $row['nama_petugas']; ?></td>
                    <td style="text-align: center;">
                        <a href="petugasubah.php?id=<?= $row['id_petugas']; ?>" class="btn-action btn-edit">
                            <i class="fa-solid fa-pen-to-square"></i> Ubah
                        </a>
                        <a href="petugashapus.php?id=<?= $row['id_petugas']; ?>" class="btn-action btn-hapus" onclick="return confirm('Hapus petugas ini?')">
                            <i class="fa-solid fa-trash"></i> Hapus
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
                
                <?php if(mysqli_num_rows($query) == 0): ?>
                <tr>
                    <td colspan="3" style="text-align: center; color: var(--text-muted); padding: 30px;">Belum ada data petugas.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

</body>
</html>