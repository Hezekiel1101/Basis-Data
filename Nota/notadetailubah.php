<?php 
include '../koneksi.php'; 

// 1. Ambil data lama
if (isset($_GET['nota_no']) && isset($_GET['id_menu'])) {
    $nota_no = $_GET['nota_no'];
    $id_menu = $_GET['id_menu'];
    
    // Ambil data detail item yang mau diubah
    $query = mysqli_query($conn, "SELECT dn.*, m.nama_menu, m.harga_menu 
                                  FROM detail_nota dn 
                                  JOIN menu m ON dn.id_menu = m.id_menu 
                                  WHERE dn.nota_number = '$nota_no' AND dn.id_menu = '$id_menu'");
    $data = mysqli_fetch_array($query);
    
    if (!$data) {
        echo "<script>alert('Data pesanan tidak ditemukan!'); window.location='notadetaillihat.php?id=$nota_no';</script>";
        exit;
    }
}

// 2. Proses Simpan Perubahan
if (isset($_POST['update'])) {
    $nota_number = $_POST['nota_no'];
    $id_menu_old = $_POST['id_menu_old']; 
    $id_menu_new = $_POST['id_menu'];     
    $banyaknya   = $_POST['banyaknya'];
    $jumlah      = $_POST['jumlah'];

    $query_update = "UPDATE detail_nota SET 
                     id_menu = '$id_menu_new', 
                     banyaknya = '$banyaknya', 
                     jumlah_harga = '$jumlah' 
                     WHERE nota_number = '$nota_number' AND id_menu = '$id_menu_old'";
    
    if (mysqli_query($conn, $query_update)) {
        // Hitung ulang total nota utama
        $res_hitung = mysqli_query($conn, "SELECT SUM(jumlah_harga) AS total FROM detail_nota WHERE nota_number = '$nota_number'");
        $total_akhir = mysqli_fetch_assoc($res_hitung)['total'];
        mysqli_query($conn, "UPDATE nota SET jumlah_total='$total_akhir' WHERE nota_number = '$nota_number'");
        
        // Balik ke notadetaillihat
        echo "<script>alert('Pesanan diperbarui!'); window.location.href = 'notadetaillihat.php?id=$nota_number';</script>";
        exit;
    }
}
?>

<!doctype html>
<html lang="id">
<head>
    <title>Ubah Item - Kebon Sirih</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body { background: #fdfaf3; font-family: 'Plus Jakarta Sans', sans-serif; }
        .form-container { background: white; padding: 35px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); margin-top: 50px; border: 1px solid #e7e2d8; }
        .btn-update { background: #f97316; color: white; font-weight: 800; border: none; padding: 12px; border-radius: 12px; width: 100%; transition: 0.3s; }
        .btn-update:hover { background: #d35400; transform: translateY(-2px); }
        .label-custom { font-weight: 700; color: #78716c; font-size: 11px; text-transform: uppercase; }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="form-container">
                <h4 class="text-center mb-4" style="color: #8b1a1a; font-weight: 800;">EDIT PESANAN</h4>
                
                <form action="" method="post">
                    <input type="hidden" name="id_menu_old" value="<?= $data['id_menu']; ?>">
                    
                    <div class="form-group">
                        <label class="label-custom">Nomor Nota</label>
                        <input name="nota_no" class="form-control font-weight-bold" value="<?= $data['nota_number']; ?>" readonly>
                    </div>

                    <div class="form-group">
                        <label class="label-custom">Menu</label>
                        <select class="form-control" name="id_menu" id="id_menu" required onchange="hitungTotal()">
                            <?php
                            $q_menu = mysqli_query($conn, "SELECT * FROM menu ORDER BY nama_menu ASC");
                            while ($m = mysqli_fetch_array($q_menu)) {
                                $s = ($m['id_menu'] == $data['id_menu']) ? 'selected' : '';
                                echo "<option value='$m[id_menu]' data-harga='$m[harga_menu]' $s>$m[nama_menu] - Rp " . number_format($m['harga_menu'], 0, ',', '.') . "</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <label class="label-custom">Qty</label>
                            <input type="number" name="banyaknya" id="banyaknya" class="form-control" value="<?= $data['banyaknya']; ?>" required oninput="hitungTotal()">
                        </div>
                        <div class="col-6">
                            <label class="label-custom">Subtotal</label>
                            <input type="number" name="jumlah" id="jumlah" class="form-control" value="<?= $data['jumlah_harga']; ?>" readonly style="background: #fdfaf3; color: #f97316; font-weight: 800;">
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" name="update" class="btn btn-update">Update Pesanan</button>
                        <a href="notadetaillihat.php?id=<?= $data['nota_number']; ?>" class="btn btn-block text-muted mt-2">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function hitungTotal() {
        const select = document.getElementById("id_menu");
        const qty = document.getElementById("banyaknya").value;
        const harga = select.options[select.selectedIndex].getAttribute("data-harga");
        const inputTotal = document.getElementById("jumlah");
        inputTotal.value = (harga && qty) ? harga * qty : 0;
    }
</script>

</body>
</html>