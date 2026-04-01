<?php
include('../config.php');

// 1. Fetch the latest news info for the Toast Notification
$latest = mysqli_query($conn, "SELECT id, tajuk, penerangan FROM contents ORDER BY id DESC LIMIT 1");
$latest_data = mysqli_fetch_assoc($latest);

// 2. Count the total number of news items for the Bell Badge
$count_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM contents");
$count_data = mysqli_fetch_assoc($count_res);

$response = [
    'id' => $latest_data['id'] ?? 0,
    'tajuk' => $latest_data['tajuk'] ?? '',
    'penerangan' => $latest_data['penerangan'] ?? '',
    'total_count' => $count_data['total'] ?? 0
];

header('Content-Type: application/json');
echo json_encode($response);
?>