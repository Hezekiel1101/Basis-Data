<?php
include '../koneksi.php';

if (isset($_GET['nota_no']) && isset($_GET['id_menu'])) {
    $nota_no = $_GET['nota_no'];
    $id_menu = $_GET['id_menu'];

    // 1. Hapus item spesifik dari detail_nota
    $query_hapus = mysqli_query($conn, "DELETE FROM detail_nota WHERE nota_number = '$nota_no' AND id_menu = '$id_menu'");

    if ($query_hapus) {
        // 2. HITUNG ULANG TOTAL NOTA UTAMA (Biar saldo langsung sinkron)
        $res_hitung = mysqli_query($conn, "SELECT SUM(jumlah_harga) AS total FROM detail_nota WHERE nota_number = '$nota_no'");
        $row_hitung = mysqli_fetch_assoc($res_hitung);
        
        // Jika semua item dihapus (kosong), set total jadi 0
        $total_akhir = $row_hitung['total'] ?? 0; 

        // 3. Update jumlah_total di tabel nota
        mysqli_query($conn, "UPDATE nota SET jumlah_total='$total_akhir' WHERE nota_number = '$nota_no'");

        // Langsung redirect balik tanpa interupsi "localhost says"
        header("Location: notadetaillihat.php?id=$nota_no");
        exit;
    } else {
        // Jika gagal, tampilkan error atau redirect dengan status
        header("Location: notadetaillihat.php?id=$nota_no&status=gagalhapus");
        exit;
    }
} else {
    // Kalau akses file langsung tanpa parameter, lempar ke list nota
    header("Location: notalihat.php");
    exit;
}
?>