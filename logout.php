<?php
session_start();

// Hapus semua data session biar aman
session_destroy();

// Lempar balik ke Landing Page (Index)
header("location:index.php");
exit();
?>