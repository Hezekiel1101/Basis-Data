<?php 
include 'koneksi.php'; 

// Hitung total data untuk overview
$n = mysqli_query($conn, "SELECT * FROM nota"); 
$t_n = ($n) ? mysqli_num_rows($n) : 0;

$m = mysqli_query($conn, "SELECT * FROM menu"); 
$t_m = ($m) ? mysqli_num_rows($m) : 0;

$p = mysqli_query($conn, "SELECT * FROM petugas"); 
$t_p = ($p) ? mysqli_num_rows($p) : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Kebon Sirih System</title>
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
            width: 290px;
            background: var(--bg-sidebar);
            padding: 30px 20px;
            position: fixed;
            height: 100vh;
            display: flex;
            flex-direction: column;
            z-index: 100;
            box-shadow: 5px 0 20px rgba(0,0,0,0.15);
        }

        .sidebar-brand-img {
            width: 100%;
            height: 73px; 
            border-radius: 20px; 
            object-fit: cover; 
            margin-bottom: 15px; 
            border: 2px solid var(--accent); 
            background: #fff;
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
            width: 100%;
            height: 250px;
            background: linear-gradient(to right, rgba(0,0,0,0.7), rgba(0,0,0,0.1)), 
                        url('https://asset.kompas.com/crops/dX69KC8EfuV-5VDiDFlSjR4CQgI=/0x346:1000x1013/1200x800/data/photo/2020/04/03/5e863ae043415.jpg');
            background-size: cover;
            background-position: center;
            border-radius: 25px;
            margin-bottom: 40px;
            display: flex;
            align-items: center;
            padding: 0 40px;
            color: #fff;
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }

        .hero-text h1 { font-size: 36px; font-weight: 800; }
        .hero-text p { font-size: 18px; opacity: 0.9; }

        .header-title { 
            margin-bottom: 30px; 
            padding-bottom: 15px;
            border-bottom: 2px solid var(--border);
        }
        .header-title h1 { font-size: 28px; font-weight: 800; color: var(--warm-red); }

        /* STATS GRID */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        /* Link Wrapper untuk Bento Box */
        .bento-link {
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .bento-box {
            background: var(--bg-card);
            border-radius: 20px;
            padding: 30px;
            transition: 0.3s ease;
            border: 1px solid var(--border);
            position: relative;
            box-shadow: 0 6px 0px #e2ddd5;
            cursor: pointer;
        }

        .bento-box:hover { 
            transform: translateY(-5px);
            box-shadow: 0 12px 20px rgba(0,0,0,0.08);
            border-color: var(--accent);
        }

        .label { 
            color: var(--text-muted); 
            font-size: 12px; font-weight: 800; text-transform: uppercase; 
            letter-spacing: 1px; margin-bottom: 15px; display: block;
        }

        .number { 
            font-size: 58px; font-weight: 800; 
            color: var(--accent); line-height: 1; display: block;
        }
        
        .desc { 
            color: var(--warm-red); font-weight: 700;
            font-size: 14px; margin-top: 10px;
        }

        .logout-link { 
            margin-top: auto; color: #fff !important; font-weight: 700; 
            text-align: center; text-decoration: none; padding: 15px; 
            border-radius: 12px; background: #991b1b; 
        }
        .logout-link:hover { opacity: 0.9; }
    </style>
</head>
<body>

<nav class="sidebar">
    <img src="Screenshot.png" class="sidebar-brand-img" alt="Branding">
    
    <div class="menu-list">
        <a href="dashboard.php" class="active"><i class="fa-solid fa-house-chimney"></i> Dashboard</a>
        <a href="Petugas/petugaslihat.php"><i class="fa-solid fa-users"></i> Petugas</a>
        <a href="Menu/menulihat.php"><i class="fa-solid fa-utensils"></i> Menu</a>
        <a href="Nota/notalihat.php"><i class="fa-solid fa-receipt"></i> Nota</a>
    </div>

    <a href="logout.php" class="logout-link" onclick="return confirm('Sudah selesai?')">KELUAR</a>
</nav>

<main class="main-content">
    <div class="hero-banner">
        <div class="hero-text">
            <h1>Selamat Datang</h1>
            <p>Kelola operasional dengan satu sistem.</p>
        </div>
    </div>

    <div class="header-title">
        <h1>Overview Operasional</h1>
    </div>

    <div class="stats-container">
        <a href="Nota/notalihat.php" class="bento-link">
            <div class="bento-box">
                <span class="label">Nota</span>
                <span class="number"><?= $t_n; ?></span>
                <p class="desc">Nota Berjalan</p>
            </div>
        </a>

        <a href="Menu/menulihat.php" class="bento-link">
            <div class="bento-box">
                <span class="label">Menu</span>
                <span class="number"><?= $t_m; ?></span>
                <p class="desc">Menu Tersedia</p>
            </div>
        </a>

        <a href="Petugas/petugaslihat.php" class="bento-link">
            <div class="bento-box">
                <span class="label">Petugas</span>
                <span class="number"><?= $t_p; ?></span>
                <p class="desc">Petugas Tersedia</p>
            </div>
        </a>
    </div>
</main>

</body>
</html>