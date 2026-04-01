<?php
include('config.php');

if(isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    
    // Find the image filename first so we can delete the file from the uploads folder
    $check = mysqli_query($conn, "SELECT gambar FROM contents WHERE id = $id");
    $data = mysqli_fetch_assoc($check);
    
    // If an image exists, delete the file from the folder
    if($data && !empty($data['gambar'])) {
        $file_path = "uploads/" . $data['gambar'];
        if (file_exists($file_path)) {
            unlink($file_path); 
        }
    }
    
    // Delete the record from the database
    $query = mysqli_query($conn, "DELETE FROM contents WHERE id = $id");
    
    // Redirect back to the content page
    header("Location: index.php?page=content&status=deleted");
    exit();
}
?>