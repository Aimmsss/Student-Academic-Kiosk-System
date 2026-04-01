<?php
include('config.php');

// --- LOGIC: AUTO-GENERATE NEXT ADMIN ID ---
$query = "SELECT admin_id FROM admin_profile ORDER BY id DESC LIMIT 1";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $last_id = $row['admin_id']; // Fetch last ID like "ADM-005"
    $number = (int)str_replace("ADM-", "", $last_id); // Extract number
    $new_id = "ADM-" . str_pad($number + 1, 3, "0", STR_PAD_LEFT); // Increment to "ADM-006"
} else {
    $new_id = "ADM-001"; // Default if database is empty
}

$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $nama     = mysqli_real_escape_string($conn, $_POST['fullname']);
    $admin_id = $new_id; // Use the auto-generated ID
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $telefon  = mysqli_real_escape_string($conn, $_POST['telefon']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    
    // Join date format
    $tarikh_sertai = date('F Y');

    $sql = "INSERT INTO admin_profile (admin_id, nama, email, telefon, tarikh_sertai, username, password) 
            VALUES ('$admin_id', '$nama', '$email', '$telefon', '$tarikh_sertai', '$username', '$password')";

    if (mysqli_query($conn, $sql)) {
        $message = "Success! Admin account $admin_id has been registered.";
        $message_type = "success";
        header("refresh:2;url=login.php");
    } else {
        $message = "Error: " . mysqli_error($conn);
        $message_type = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #a8c0ff, #3f2b96);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 1.5rem;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 2rem;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            padding: 2.5rem;
            width: 100%;
            max-width: 480px;
        }

        .form-input {
            width: 100%;
            padding: 0.75rem 1.25rem;
            border-radius: 0.75rem;
            border: 2px solid #e2e8f0;
            background-color: #f8fafc;
            transition: all 0.3s ease;
            font-size: 0.875rem;
        }

        .form-input:focus {
            outline: none;
            border-color: #3f2b96;
            background-color: #ffffff;
            box-shadow: 0 0 0 4px rgba(63, 43, 150, 0.1);
        }

        /* Styling for the Read-Only Auto-ID field */
        .form-input-readonly {
            background-color: #edf2f7;
            color: #718096;
            cursor: not-allowed;
            font-weight: 600;
        }

        .btn-primary {
            background: linear-gradient(to right, #6a82fb, #fc5c7d);
            color: white;
            padding: 1rem;
            border-radius: 0.75rem;
            font-weight: 700;
            width: 100%;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(252, 92, 125, 0.3);
            border: none;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(252, 92, 125, 0.4);
        }

        .message-box {
            padding: 0.75rem;
            border-radius: 0.75rem;
            margin-bottom: 1.5rem;
            text-align: center;
            font-size: 0.8125rem;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="glass-card">
    <div class="text-center mb-6">
        <h1 class="text-2xl font-bold text-[#3f2b96] mb-1">Admin Registration</h1>
        <p class="text-gray-500 italic text-xs uppercase tracking-widest">OACS Management System</p>
    </div>

    <?php if($message): ?>
        <div class="message-box <?= $message_type == 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' ?>">
            <?= $message ?>
        </div>
    <?php endif; ?>

    <form action="register.php" method="POST" class="grid grid-cols-1 gap-4">
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase ml-2 mb-1">Admin ID</label>
                <input type="text" name="admin_id" class="form-input form-input-readonly" value="<?= $new_id ?>" readonly>
            </div>
            <div>
                <label class="block text-[10px] font-bold text-gray-400 uppercase ml-2 mb-1">Username</label>
                <input type="text" name="username" class="form-input" placeholder="Enter Username" required>
            </div>
        </div>

        <div>
            <label class="block text-[10px] font-bold text-gray-400 uppercase ml-2 mb-1">Full Name</label>
            <input type="text" name="fullname" class="form-input" placeholder="Admin Full Name" required>
        </div>

        <div>
            <label class="block text-[10px] font-bold text-gray-400 uppercase ml-2 mb-1">Official Email</label>
            <input type="email" name="email" class="form-input" placeholder="admin@uptm.edu.my" required>
        </div>

        <div>
            <label class="block text-[10px] font-bold text-gray-400 uppercase ml-2 mb-1">Phone Number</label>
            <input type="text" name="telefon" class="form-input" placeholder="012-3456789" required>
        </div>

        <div>
            <label class="block text-[10px] font-bold text-gray-400 uppercase ml-2 mb-1">Password</label>
            <input type="password" name="password" class="form-input" placeholder="••••••••" required>
        </div>

        <button type="submit" class="btn-primary mt-2">Register Now</button>
    </form>

    <div class="mt-6 text-center text-sm text-gray-600">
        Already have an account? 
        <a href="login.php" class="text-[#3f2b96] font-bold hover:underline">Login Here</a>
    </div>
</div>

</body>
</html>