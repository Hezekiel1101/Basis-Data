<?php 
include '../koneksi.php'; 

// 1. Ambil ID Nota dari URL
if (isset($_GET['nota_no'])) {
    $nota_no = $_GET['nota_no'];
} else {
    header("Location: ../Nota/notalihat.php");
    exit;
}

// 2. Proses Simpan Item
if (isset($_POST['tambah_item'])) {
    $nota_number = $_POST['nota_no'];
    $id_menu     = $_POST['id_menu'];
    $qty         = $_POST['qty'];
    $subtotal    = $_POST['subtotal'];

    $query = mysqli_query($conn, "INSERT INTO detail_nota (nota_number, id_menu, banyaknya, jumlah_harga) 
                                  VALUES ('$nota_number', '$id_menu', '$qty', '$subtotal')");
    
    if ($query) {
        // Update total di tabel nota utama secara otomatis
        $res_hitung = mysqli_query($conn, "SELECT SUM(jumlah_harga) AS total FROM detail_nota WHERE nota_number = '$nota_number'");
        $total_akhir = mysqli_fetch_assoc($res_hitung)['total'];
        mysqli_query($conn, "UPDATE nota SET jumlah_total='$total_akhir' WHERE nota_number = '$nota_number'");

        // Langsung redirect balik ke tampilan detail nota tanpa alert
        header("Location: notadetaillihat.php?id=$nota_number");
        exit;
    } else {
        // Jika gagal, tetap redirect ke halaman detail dengan status error
        header("Location: notadetaillihat.php?id=$nota_number&status=gagal");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Menu - Kebon Sirih</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body { background: #fdfaf3; font-family: 'Plus Jakarta Sans', sans-serif; }
        .form-container { 
            background: white; padding: 40px; border-radius: 25px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.05); margin-top: 50px; 
            border: 1px solid #e7e2d8; 
        }
        
        .form-control {
            height: 52px !important;
            padding: 0 15px !important;
            line-height: 52px !important;
            border-radius: 12px;
            border: 2px solid #e7e2d8;
            font-weight: 600;
            font-size: 15px;
        }

        .btn-tambah { 
            background: #f97316; color: white; font-weight: 800; border: none; 
            padding: 15px; border-radius: 12px; width: 100%; transition: 0.3s; 
        }
        .btn-tambah:hover { background: #d35400; transform: translateY(-2px); }
        .label-custom { font-weight: 700; color: #78716c; font-size: 11px; text-transform: uppercase; margin-bottom: 10px; display: block; }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="form-container">
                <h4 class="text-center mb-4" style="color: #8b1a1a; font-weight: 800;">TAMBAH MENU</h4>
                
                <form action="" method="post">
                    <div class="form-group">
                        <label class="label-custom">Nomor Nota</label>
                        <input name="nota_no" class="form-control" value="<?= $nota_no; ?>" readonly style="background-color: #f8f9fa;">
                    </div>

                    <div class="form-group">
                        <label class="label-custom">Pilih Menu Kebon Sirih</label>
                        <select class="form-control" name="id_menu" id="id_menu" required onchange="hitungSubtotal()">
                            <option value="">-- Pilih Pesanan --</option>
                            <?php
                            $q_menu = mysqli_query($conn, "SELECT * FROM menu ORDER BY nama_menu ASC");
                            while ($m = mysqli_fetch_array($q_menu)) {
                                echo "<option value='$m[id_menu]' data-harga='$m[harga_menu]'>$m[nama_menu] - Rp " . number_format($m['harga_menu'], 0, ',', '.') . "</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <label class="label-custom">Jumlah (Qty)</label>
                            <input type="number" name="qty" id="qty" class="form-control" placeholder="0" min="1" required oninput="hitungSubtotal()">
                        </div>
                        <div class="col-6">
                            <label class="label-custom">Subtotal (Rp)</label>
                            <input type="number" name="subtotal" id="subtotal" class="form-control" value="0" readonly style="background: #fdfaf3; color: #f97316; font-weight: 800;">
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" name="tambah_item" class="btn-tambah">Simpan ke Pesanan</button>
                        <a href="notadetaillihat.php?id=<?= $nota_no; ?>" class="btn btn-block text-muted mt-2" style="font-weight: 600;">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function hitungSubtotal() {
        const select = document.getElementById("id_menu");
        const qty = document.getElementById("qty").value;
        const harga = select.options[select.selectedIndex].getAttribute("data-harga");
        const inputSubtotal = document.getElementById("subtotal");
        
        if (harga && qty) {
            inputSubtotal.value = parseInt(harga) * parseInt(qty);
        } else {
            inputSubtotal.value = 0;
        }
    }
</script>

</body>
</html>