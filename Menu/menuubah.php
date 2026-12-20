<?php 
include '../koneksi.php'; 

// 1. Ambil ID dari URL
if(!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: menulihat.php");
    exit;
}
$id = $_GET['id'];

// 2. Ambil data lama menu berdasarkan ID
$data = mysqli_query($conn, "SELECT * FROM menu WHERE id_menu='$id'");
$d = mysqli_fetch_array($data);

if(!$d) {
    header("Location: menulihat.php");
    exit;
}

// 3. Proses Update saat tombol Update diklik
if(isset($_POST['update'])){
    $nama = $_POST['nama_menu'];
    $harga = $_POST['harga_menu'];
    $query = mysqli_query($conn, "UPDATE menu SET nama_menu='$nama', harga_menu='$harga' WHERE id_menu='$id'");
    
    if($query){ 
        // Langsung pindah halaman tanpa alert localhost says
        header("Location: menulihat.php?pesan=berhasil");
        exit;
    } else {
        echo "Gagal: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Menu - Kebon Sirih System</title>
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
        body { background-color: var(--bg-body); color: var(--text-main); min-height: 100vh; display: flex; }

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
            padding: 16px 20px; margin-bottom: 8px; border-radius: 14px; font-weight: 600;
        }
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
            margin-bottom: 30px; padding-bottom: 15px; border-bottom: 2px solid var(--border);
        }
        .header-flex h1 { font-size: 28px; font-weight: 800; color: var(--warm-red); }

        /* TABLE CONTAINER */
        .table-container {
            background: var(--bg-card); border-radius: 20px; padding: 20px;
            border: 1px solid var(--border); box-shadow: 0 6px 0px #e2ddd5;
        }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { 
            text-align: left; padding: 15px; color: var(--text-muted); 
            font-size: 13px; text-transform: uppercase; border-bottom: 2px solid var(--bg-body);
        }
        td { padding: 20px 15px; border-bottom: 1px solid var(--border); }

        /* INPUTS */
        input[type="text"], input[type="number"] {
            width: 100%; padding: 12px 15px; border-radius: 10px; 
            border: 2px solid var(--border); font-size: 15px; font-weight: 600; 
            outline: none; transition: 0.3s;
        }
        input:focus { border-color: var(--accent); background: #fffcf9; }

        .badge-id {
            background: var(--bg-body); color: var(--accent);
            padding: 8px 15px; border-radius: 10px; font-weight: 800; font-size: 15px;
            border: 1px dashed var(--accent);
        }

        /* BUTTONS */
        .btn-update {
            background: #27ae60; color: #fff; border: none;
            padding: 12px 25px; border-radius: 10px; font-weight: 700;
            cursor: pointer; transition: 0.3s; display: inline-flex; align-items: center; gap: 8px;
        }
        .btn-update:hover { background: #219150; transform: translateY(-2px); }

        .btn-batal {
            background: #f3f4f6; color: #6b7280; text-decoration: none;
            padding: 12px 25px; border-radius: 10px; font-weight: 700;
            margin-left: 8px; font-size: 14px; display: inline-flex; align-items: center;
        }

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
        <a href="../Petugas/petugaslihat.php"><i class="fa-solid fa-users"></i> Petugas</a>
        <a href="menulihat.php" class="active"><i class="fa-solid fa-utensils"></i> Menu</a>
        <a href="../Nota/notalihat.php"><i class="fa-solid fa-receipt"></i> Nota</a>
    </div>
    <a href="../logout.php" class="logout-link">KELUAR</a>
</nav>

<main class="main-content">
    <div class="hero-banner">
        <div>
            <h1 style="font-size: 32px; font-weight: 800;">Ubah Data Menu</h1>
            <p>Perbarui informasi menu</p>
        </div>
    </div>

    <div class="header-flex">
        <h1>Form Edit Menu</h1>
    </div>

    <div class="table-container">
        <form action="" method="POST">
            <table>
                <thead>
                    <tr>
                        <th style="width: 20%;">ID Menu</th>
                        <th style="width: 35%;">Nama Menu</th>
                        <th style="width: 25%;">Harga (Rp)</th>
                        <th style="text-align: center; width: 20%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><span class="badge-id">M <?php echo $d['id_menu']; ?></span></td>
                        
                        <td>
                            <input type="text" name="nama_menu" value="<?php echo $d['nama_menu']; ?>" required autofocus>
                        </td>
                        
                        <td>
                            <input type="number" name="harga_menu" value="<?php echo $d['harga_menu']; ?>" required>
                        </td>
                        
                        <td style="text-align: center;">
                            <button type="submit" name="update" class="btn-update">
                                <i class="fa-solid fa-rotate"></i> Simpan
                            </button>
                            <a href="menulihat.php" class="btn-batal">Batal</a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </form>
    </div>
</main>

</body>
</html>