<?php
include('../config.php');
$msg = mysqli_real_escape_string($conn, $_POST['text']);
// Cari keyword dalam tajuk atau penerangan
$query = "SELECT * FROM contents WHERE tajuk LIKE '%$msg%' OR penerangan LIKE '%$msg%' LIMIT 1";
$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) > 0){
    $row = mysqli_fetch_assoc($result);
    echo "In My Record: " . $row['penerangan'];
} else {
    echo "Sorry, I didn't find anything about it '$msg'. Could you please try asking in a different way or provide more details?";
}
?>