<?php
include('config.php'); 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize input data
    $tajuk = mysqli_real_escape_string($conn, $_POST['tajuk']);
    $penerangan = mysqli_real_escape_string($conn, $_POST['penerangan']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']); 
    
    $semua_gambar_baru = "";
    $uploaded_images = []; // Array untuk simpan banyak nama gambar
    $img_ref_code = ""; // Variable for the sequential image code

    // Check if files are uploaded (sekarang semak sebagai array)
    if (isset($_FILES['gambar']) && !empty($_FILES['gambar']['name'][0])) {
        
        // --- START GENERATE SEQUENTIAL CODE (e.g., OACS-0001) ---
        // Get the latest ID from the contents table
        $query_last = mysqli_query($conn, "SELECT id FROM contents ORDER BY id DESC LIMIT 1");
        $row_last = mysqli_fetch_assoc($query_last);
        
        // If the table is empty, start with 0, otherwise use the last ID
        $last_id = ($row_last) ? $row_last['id'] : 0;
        $next_number = $last_id + 1;

        // Format to 4 digits (e.g., 1 becomes 0001)
        $formatted_number = str_pad($next_number, 4, "0", STR_PAD_LEFT);
        $img_ref_code = "OACS-" . $formatted_number;
        // --- END GENERATE CODE ---

        // Kira berapa banyak gambar yang di-upload
        $total_files = count($_FILES['gambar']['name']);

        // Looping untuk upload setiap gambar
        for ($i = 0; $i < $total_files; $i++) {
            if ($_FILES['gambar']['error'][$i] == 0) {
                $ext = pathinfo($_FILES['gambar']['name'][$i], PATHINFO_EXTENSION);
                $nama_fail_baru = time() . '_' . uniqid() . '.' . $ext;
                
                // Pindahkan fail
                if (move_uploaded_file($_FILES['gambar']['tmp_name'][$i], 'uploads/' . $nama_fail_baru)) {
                    // Masukkan nama fail yang berjaya ke dalam array
                    $uploaded_images[] = $nama_fail_baru;
                } else {
                    echo "Error: Failed to upload image to the uploads folder.";
                    exit();
                }
            }
        }
        
        // Gabungkan semua nama fail gambar yang berjaya guna koma (contoh: gambar1.jpg,gambar2.png)
        $semua_gambar_baru = implode(",", $uploaded_images);
    }

    // Insert data into 'contents' table including the new img_code and combined image names
    $sql = "INSERT INTO contents (tajuk, penerangan, gambar, kategori, img_code) 
            VALUES ('$tajuk', '$penerangan', '$semua_gambar_baru', '$kategori', '$img_ref_code')";

    if (mysqli_query($conn, $sql)) {
        header("Location: index.php?page=content");
        exit();
    } else {
        echo "Database Error: " . mysqli_error($conn);
    }
}
?>