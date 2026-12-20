<?php 
include '../koneksi.php'; 

// --- LOGIKA OTOMATIS NOMOR NOTA (Format: A 03986) ---
$query_auto = mysqli_query($conn, "SELECT max(nota_number) as kodeTerbesar FROM nota");
$data_auto = mysqli_fetch_array($query_auto);
$kodeNota = $data_auto['kodeTerbesar'];

$urutan = (int) substr($kodeNota, 2);
$urutan++;

$huruf = "A ";
$idOtomatis = $huruf . sprintf("%05s", $urutan);
// ---------------------------------------------------

// Proses Simpan Nota
if (isset($_POST['proses'])) {
    $nota_no = $_POST['nota_no']; 
    $tanggal = $_POST['tanggal'];
    $id_petugas = $_POST['id_petugas'];
    
    // 1. Cek duplikat - Langsung balik kalau ada tanpa alert
    $cek = mysqli_query($conn, "SELECT nota_number FROM nota WHERE nota_number = '$nota_no'");
    if (mysqli_num_rows($cek) > 0) {
        header("Location: notalihat.php?status=duplikat");
        exit;
    }

    // 2. Insert data awal
    $query = mysqli_query($conn, "INSERT INTO nota (nota_number, tanggal, id_petugas, jumlah_total) 
                                   VALUES ('$nota_no', '$tanggal', '$id_petugas', 0)");
    
    if ($query) {
        // Langsung pindah ke halaman detail nota (isi menu) tanpa alert "localhost says"
        header("Location: notadetaillihat.php?id=$nota_no");
        exit;
    } else {
        header("Location: notalihat.php?status=gagal");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Nota - Kebon Sirih System</title>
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

        .main-content { flex: 1; margin-left: 290px; padding: 45px; }

        .hero-banner {
            width: 100%; height: 180px;
            background: linear-gradient(to right, rgba(0,0,0,0.7), rgba(0,0,0,0.2)), 
                        url('https://asset.kompas.com/crops/dX69KC8EfuV-5VDiDFlSjR4CQgI=/0x346:1000x1013/1200x800/data/photo/2020/04/03/5e863ae043415.jpg');
            background-size: cover; background-position: center;
            border-radius: 25px; margin-bottom: 40px;
            display: flex; align-items: center; padding: 0 40px; color: #fff;
        }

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

        input, select {
            width: 100%; padding: 12px 15px; border-radius: 10px; 
            border: 2px solid var(--border); font-size: 15px; font-weight: 600; 
            outline: none; transition: 0.3s; background: white;
            height: 50px;
        }
        input:focus, select:focus { border-color: var(--accent); background: #fffcf9; }
        input[readonly] { background-color: #f8f9fa; cursor: not-allowed; }

        .btn-simpan {
            background: #27ae60; color: #fff; border: none;
            padding: 12px 25px; border-radius: 10px; font-weight: 700;
            cursor: pointer; transition: 0.2s; display: inline-flex; align-items: center; gap: 8px;
        }
        .btn-simpan:hover { background: #219150; transform: translateY(-2px); }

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
        <a href="../Menu/menulihat.php"><i class="fa-solid fa-utensils"></i> Menu</a>
        <a href="notalihat.php" class="active"><i class="fa-solid fa-receipt"></i> Nota</a>
    </div>
    <a href="../logout.php" class="logout-link">KELUAR</a>
</nav>

<main class="main-content">
    <div class="hero-banner">
        <div>
            <h1 style="font-size: 32px; font-weight: 800;">Buat Nota Transaksi</h1>
            <p>Mulai pesanan baru untuk pelanggan Kebon Sirih.</p>
        </div>
    </div>

    <div class="table-container">
        <form action="" method="POST">
            <table>
                <thead>
                    <tr>
                        <th style="width: 25%;">Nomor Nota</th>
                        <th style="width: 25%;">Tanggal</th>
                        <th style="width: 30%;">Petugas</th>
                        <th style="text-align: center; width: 20%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <input type="text" name="nota_no" value="<?= $idOtomatis; ?>" readonly required>
                        </td>
                        <td>
                            <input type="date" name="tanggal" value="<?= date('Y-m-d') ?>" required>
                        </td>
                        <td>
                            <select name="id_petugas" required>
                                <option value="">-- Pilih Kasir --</option>
                                <?php 
                                $qp = mysqli_query($conn, "SELECT * FROM petugas");
                                while($rp = mysqli_fetch_array($qp)) {
                                    echo "<option value='".$rp['id_petugas']."'>".$rp['nama_petugas']."</option>";
                                }
                                ?>
                            </select>
                        </td>
                        <td style="text-align: center;">
                            <button type="submit" name="proses" class="btn-simpan">
                                <i class="fa-solid fa-save"></i> Simpan
                            </button>
                            <a href="notalihat.php" class="btn-batal">Batal</a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </form>
    </div>
</main>

</body>
</html>