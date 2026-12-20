<?php 
include '../koneksi.php'; 

if (isset($_GET['id'])) {
    $nota_number = $_GET['id'];
    
    // 1. Hapus rincian dulu biar gak error foreign key
    $hapus_detail = mysqli_query($conn, "DELETE FROM detail_nota WHERE nota_number = '$nota_number'");

    if ($hapus_detail) {
        // 2. Baru hapus data utama di tabel nota
        $query = mysqli_query($conn, "DELETE FROM nota WHERE nota_number = '$nota_number'");
        
        // 3. Langsung balik ke notalihat tanpa pesan apapun
        header("Location: notalihat.php?status=sukses");
        exit;
    } else {
        // Jika gagal, tetep balik tapi bawa tanda gagal
        header("Location: notalihat.php?status=gagal");
        exit;
    }
} else {
    header("Location: notalihat.php");
    exit;
}
?>