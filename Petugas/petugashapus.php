<?php 
include '../koneksi.php'; 

// 1. Ambil ID petugas dari URL
if(isset($_GET['id'])){
    $id = $_GET['id'];
    
    // 2. Query hapus data petugas berdasarkan id_petugas
    $query = mysqli_query($conn, "DELETE FROM petugas WHERE id_petugas='$id'");
    
    if($query){
        // Jika berhasil, langsung balik ke petugaslihat.php
        header("Location: petugaslihat.php?status=sukses");
        exit;
    } else {
        // Jika gagal (misal petugas masih punya riwayat di tabel nota), tetap balik
        header("Location: petugaslihat.php?status=gagal");
        exit;
    }
} else {
    // Jika tidak ada ID, langsung redirect
    header("Location: petugaslihat.php");
    exit;
}
?>