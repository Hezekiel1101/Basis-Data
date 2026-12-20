<?php
include '../koneksi.php';

$id = isset($_GET['id']) ? $_GET['id'] : '';

$query = mysqli_query($conn, "SELECT nota.*, petugas.nama_petugas 
                              FROM nota 
                              JOIN petugas ON nota.id_petugas = petugas.id_petugas 
                              WHERE nota.nota_number = '$id'");
$data = mysqli_fetch_array($query);


if (!$data) {
    echo "<script>alert('Data nota tidak ditemukan!'); window.location.href='notalihat.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cetak Nota - <?= $data['nota_number'] ?></title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Courier+Prime:wght@400;700&display=swap');
        
        body { font-family: 'Courier Prime', monospace; background: #ccc; margin: 0; padding: 20px; }
        
        .kertas-nota { 
            width: 16cm; 
            min-height: 20cm; 
            background: #fff; 
            margin: auto; 
            padding: 1cm; 
            position: relative;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
            border: 1px solid #999;
        }

        /* HEADER LOGO FULL WIDTH */
        .header-logo-container {
            width: 100%;
            margin-bottom: 10px;
        }

        .img-header {
            width: 100%; 
            height: auto;
            display: block;
        }

        .alamat-list { 
            font-size: 10px; 
            margin: 5px 0; 
            line-height: 1.3; 
            border-bottom: 2px solid #000; 
            padding-bottom: 8px; 
            text-align: left; 
        }

        .meta-data { display: flex; justify-content: space-between; font-weight: bold; margin: 15px 0 10px; font-size: 15px; }

        .tabel-nota { width: 100%; border-collapse: collapse; border: 2px solid #000; }
        .tabel-nota th { border: 2px solid #000; padding: 8px; font-size: 13px; text-transform: uppercase; background: #f2f2f2; }
        .tabel-nota td { border-left: 2px solid #000; border-right: 2px solid #000; height: 30px; padding: 0 10px; font-size: 15px; border-bottom: 1px solid #000; }
        
        .text-center { text-align: center; }
        .text-right { text-align: right; }

        .footer-nota { margin-top: 20px; display: flex; justify-content: space-between; }
        .footer-left { text-align: center; width: 50%; padding-top: 10px; }
        .footer-left h3 { font-family: 'Brush Script MT', cursive; font-size: 28px; margin: 0; }
        
        .footer-right { width: 45%; }
        .jumlah-box { 
            display: flex; align-items: center; border: 2.5px solid #000; 
            padding: 8px; font-weight: bold; margin-bottom: 15px;
        }

        /* --- BAGIAN YANG DIUBAH BIAR PRINT BERSIH --- */
        @media print {
            @page {
                margin: 0; /* Ngilangin URL localhost dan tanggal di pojok kertas */
            }
            body { 
                background: none; 
                padding: 0; 
                margin: 0.5cm; /* Jarak nota dari tepi kertas */
            }
            .kertas-nota { 
                box-shadow: none; 
                border: none; 
                width: 100%; 
                margin: 0; 
                padding: 0; 
            }
            .no-print { 
                display: none; 
            }
            /* Paksa gambar logo dan warna muncul */
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>
</head>
<body onload="window.print()">

<div class="kertas-nota">
    <div class="header-logo-container">
        <img src="../Screenshot.png" class="img-header">
    </div>

    <div class="alamat-list">
        ● JL. KEBON SIRIH RAYA (PUSAT) <br>
        ● JL. SABANG RAYA<br>
        ● KARANG TENGAH RAYA NO. 1C CINERE <br>
        ● JL. RAYA PAMULANG NO. 23 <br>
        ● BINTARO 9 WALK <br>
        ● MALL BINTARO EXCHANGE LT. 1 <br>
    </div>

    <div class="meta-data">
        <span>NOTA NO. : <?= $data['nota_number'] ?></span>
        <span>Jakarta, <?= date('d / m / Y', strtotime($data['tanggal'])) ?></span>
    </div>

    <table class="tabel-nota">
        <thead>
            <tr>
                <th rowspan="2" width="15%">Banyaknya</th>
                <th rowspan="2" width="45%">JENIS PESANAN</th>
                <th colspan="2">Harga</th>
            </tr>
            <tr>
                <th width="15%">@ Porsi</th>
                <th width="25%">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $total_items = 0;
            $q_detail = mysqli_query($conn, "SELECT detail_nota.*, menu.nama_menu 
                                             FROM detail_nota 
                                             JOIN menu ON detail_nota.id_menu = menu.id_menu 
                                             WHERE detail_nota.nota_number = '$id'");
            
            while($res = mysqli_fetch_array($q_detail)){
                $total_items++;
                $harga_per_porsi = $res['jumlah_harga'] / $res['banyaknya'];
            ?>
            <tr>
                <td class="text-center"><?= $res['banyaknya'] ?></td>
                <td><?= $res['nama_menu'] ?></td>
                <td class="text-right"><?= number_format($harga_per_porsi, 0, ',', '.') ?></td>
                <td class="text-right"><?= number_format($res['jumlah_harga'], 0, ',', '.') ?></td>
            </tr>
            <?php } 
            
            for($i = $total_items; $i < 10; $i++){
                echo "<tr><td></td><td></td><td></td><td></td></tr>";
            }
            ?>
        </tbody>
    </table>

    <div class="footer-nota">
        <div class="footer-left">
            <h3>Terima Kasih</h3>
            <p style="font-size: 12px; font-family: Arial;">Anda Telah Mengunjungi Kami</p>
        </div>
        <div class="footer-right">
            <div class="jumlah-box">
                <span style="flex: 1; font-size: 14px;">Jumlah Rp.</span>
                <span style="font-size: 22px;"><?= number_format($data['jumlah_total'], 0, ',', '.') ?></span>
            </div>
            <div style="text-align: right; font-size: 13px;">
                Hormat kami,<br><br><br><br>
                <strong>( <?= $data['nama_petugas'] ?> )</strong>
            </div>
        </div>
    </div>
</div>

<div class="no-print" style="text-align: center; margin-top: 30px;">
    <button onclick="window.print()" style="padding: 12px 30px; background: #27ae60; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold;">PRINT SEKARANG</button>
    <a href="notadetaillihat.php?id=<?= $id ?>" style="margin-left: 15px; color: #666; text-decoration: none;">← Kembali</a>
</div>

</body>
</html>