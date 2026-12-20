<?php 
include '../koneksi.php'; 

// 1. Ambil ID menu dari URL
if(isset($_GET['id'])){
    $id = $_GET['id'];
    
    // 2. Query hapus data menu berdasarkan id_menu
    $query = mysqli_query($conn, "DELETE FROM menu WHERE id_menu='$id'");
    
    if($query){
        // Jika berhasil, langsung balik tanpa pesan apapun
        header("Location: menulihat.php?status=terhapus");
        exit;
    } else {
        // Jika gagal (misal karena menu sudah ada di detail_nota), balik dengan status gagal
        header("Location: menulihat.php?status=gagal_hapus");
        exit;
    }
} else {
    // Jika tidak ada ID di URL, balik ke daftar menu
    header("Location: menulihat.php");
    exit;
}
?>