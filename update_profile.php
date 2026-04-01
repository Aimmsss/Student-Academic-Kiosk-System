<?php
include('config.php'); 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize basic information
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $telefon = mysqli_real_escape_string($conn, $_POST['telefon']);

    // 1. PROCESS PASSWORD (FEATURE 1)
    $pass_query = "";
    if (!empty($_POST['new_password'])) {
        // We use password_hash for modern security
        $hashed_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
        $pass_query = ", password = '$hashed_password'";
    }

    // 2. PROCESS PROFILE IMAGE
    $img_query = "";
    if (!empty($_FILES['profile_img']['name'])) {
        $file_name = time() . '_' . $_FILES['profile_img']['name'];
        $target = 'uploads/' . $file_name;

        if (move_uploaded_file($_FILES['profile_img']['tmp_name'], $target)) {
            $img_query = ", profile_image = '$file_name'";
        }
    }

    // 3. UPDATE DATABASE
    // We combine the base info with optional image and password updates
    $sql = "UPDATE admin_profile SET 
            nama = '$nama', 
            email = '$email', 
            telefon = '$telefon' 
            $img_query 
            $pass_query 
            WHERE id = '$id'";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('System Profile updated successfully!');
                window.location.href='index.php?page=profile';
              </script>";
    } else {
        echo "Database Error: " . mysqli_error($conn);
    }
}
?>