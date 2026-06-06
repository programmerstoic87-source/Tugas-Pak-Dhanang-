<?php 
session_start();

// Hapus semua data session
session_unset();
session_destroy();

// Redirect balik ke halaman login awal
header("Location: tugasmandiri1.php");
exit;
?>