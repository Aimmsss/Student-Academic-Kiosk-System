<?php
include('config.php');

// 1. Pastikan nama table ni TEPAT macam dalam database kau
$tables = [ 'contents', 'user_satisfaction'];

try {
    // TUTUP check sekejap supaya tak sangkut Foreign Key
    mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 0");

    foreach ($tables as $table) {
        // Guna @ untuk sorok error kecil kalau table tak wujud
        $query = "TRUNCATE TABLE $table";
        mysqli_query($conn, $query);
    }

    // BUKA balik check selepas selesai
    mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1");

    // 2. REDIRECT + ALERT
    echo "<script>
            alert('Sistem berjaya di-reset ke default!');
            window.location.href = 'index.php?page=dashboard';
          </script>";

} catch (Exception $e) {
    echo "<script>
            alert('Ralat: " . addslashes($e->getMessage()) . "');
            window.location.href = 'index.php?page=dashboard';
          </script>";
}
?>