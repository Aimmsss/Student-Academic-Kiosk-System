<?php
// Set timezone to Malaysia
date_default_timezone_set('Asia/Kuala_Lumpur');

// Disable automatic MySQL error reporting to prevent white/yellow crash screens
mysqli_report(MYSQLI_REPORT_OFF);

$host = "localhost";
$user = "root";
$pass = "";
$db   = "oacs_db";

// Attempt to connect to the database
// Using '@' to suppress immediate warnings so we can handle them gracefully
$conn = @mysqli_connect($host, $user, $pass, $db);

// If connection is successful
if ($conn) {
    mysqli_query($conn, "SET time_zone = '+08:00'");
} else {
    /* CRITICAL FIX: If connection fails, we set $conn to null.
       This prevents the "mysqli_query(): Argument #1 must be of type mysqli, bool given" error.
       It will stop the infinite loading and just show an empty page or a small warning.
    */
    $conn = null;
}
?>