<?php
include('config.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $tajuk = mysqli_real_escape_string($conn, $_POST['tajuk']);
    $penerangan = mysqli_real_escape_string($conn, $_POST['penerangan']);
    
    // Get category data from the edit modal
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']); 

    // Check if the user uploaded new image(s) - check array
    if (isset($_FILES['gambar']) && !empty($_FILES['gambar']['name'][0])) {
        
        $uploaded_images = [];
        $total_files = count($_FILES['gambar']['name']);

        // Looping untuk upload setiap gambar baru
        for ($i = 0; $i < $total_files; $i++) {
            if ($_FILES['gambar']['error'][$i] == 0) {
                $ext = pathinfo($_FILES['gambar']['name'][$i], PATHINFO_EXTENSION);
                $nama_gambar = time() . '_' . uniqid() . '.' . $ext;
                
                // Move the uploaded file to the 'uploads/' folder
                if (move_uploaded_file($_FILES['gambar']['tmp_name'][$i], 'uploads/' . $nama_gambar)) {
                    $uploaded_images[] = $nama_gambar;
                }
            }
        }

        // Kalau ada gambar yang berjaya di-upload
        if (!empty($uploaded_images)) {
            $semua_gambar_baru = implode(",", $uploaded_images);
            
            // Optional: Delete the old image file from the server here if needed
            
            // Update SQL: Including new images (replace old ones) and category
            $sql = "UPDATE contents SET tajuk='$tajuk', penerangan='$penerangan', kategori='$kategori', gambar='$semua_gambar_baru' WHERE id=$id";
        } else {
            header("Location: index.php?page=content&status=upload_error");
            exit();
        }
        
    } else {
        // Update SQL: Category and text only (keep existing images)
        $sql = "UPDATE contents SET tajuk='$tajuk', penerangan='$penerangan', kategori='$kategori' WHERE id=$id";
    }

    if (mysqli_query($conn, $sql)) {
        header("Location: index.php?page=content&status=updated");
    } else {
        header("Location: index.php?page=content&status=error");
    }
}
?>