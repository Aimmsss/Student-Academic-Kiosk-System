<?php
include('config.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['admin_id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $password = $_POST['password'];
    
    // 1. PROSES GAMBAR
    $img_name = $_FILES['profile_img']['name'];
    $sql_update_img = "";

    if (!empty($img_name)) {
        $ext = pathinfo($img_name, PATHINFO_EXTENSION);
        $new_name = "admin_" . time() . "." . $ext;
        $target = "uploads/" . $new_name;

        if (move_uploaded_file($_FILES['profile_img']['tmp_name'], $target)) {
            $sql_update_img = ", profile_image = '$new_name'";
        }
    }

    // 2. PROSES PASSWORD
    $sql_pw = "";
    if (!empty($password)) {
        // Kau boleh letak hash md5() atau password_hash() kat sini
        $sql_pw = ", password = '$password'"; 
    }

    // 3. UPDATE DATABASE
    $query = "UPDATE admin SET username = '$name' $sql_update_img $sql_pw WHERE id = '$id'";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Profile updated successfully!'); window.location.href='index.php?page=profile';</script>";
    } else {
        echo "<script>alert('Error updating profile.'); window.location.href='index.php?page=profile';</script>";
    }
}
?>