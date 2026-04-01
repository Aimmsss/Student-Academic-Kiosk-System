<?php
// 1. Mulakan sesi
session_start();

// 2. Padamkan semua pembolehubah sesi (clear variables)
$_SESSION = array();

// 3. Musnahkan sesi sepenuhnya (destroy session)
session_destroy();

// 4. Alihkan pengguna kembali ke halaman Login
header("Location: login.php");
exit();
?>