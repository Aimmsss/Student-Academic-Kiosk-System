<?php
// 1. Start Session
session_start();
include('config.php'); // Ensure your database connection file exists

// 2. If already logged in, redirect to index.php
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: index.php");
    exit();
}

// 3. AJAX Login Logic
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['ajax_login'])) {
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']);

    // QUERY: Find admin based on username AND password
    $sql = "SELECT * FROM admin_profile WHERE username = '$user' AND password = '$pass' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        
        // Save data into Session
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_id'] = $row['admin_id'];
        $_SESSION['admin_name'] = $row['nama']; // Full name from DB
        
        echo json_encode(['status' => 'success']);
        exit();
    } else {
        // If username or password is incorrect
        echo json_encode(['status' => 'error', 'message' => 'Invalid Username or Password!']);
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | OACS Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #a8c0ff, #3f2b96);
            display: flex; justify-content: center; align-items: center;
            min-height: 100vh; margin: 0; padding: 1.5rem;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 2rem;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            padding: 3rem 2.5rem; width: 100%; max-width: 450px;
        }
        .form-input {
            width: 100%; padding: 0.875rem 1.25rem; border-radius: 0.75rem;
            border: 2px solid #e2e8f0; background-color: #f8fafc; transition: all 0.3s ease;
        }
        .form-input:focus {
            outline: none; border-color: #3f2b96; background-color: #ffffff;
            box-shadow: 0 0 0 4px rgba(63, 43, 150, 0.1);
        }
        .btn-primary {
            background: linear-gradient(to right, #6a82fb, #fc5c7d);
            color: white; padding: 1rem; border-radius: 0.75rem;
            font-weight: 700; width: 100%; transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(252, 92, 125, 0.3); border: none; cursor: pointer;
        }
        .message-box {
            padding: 1rem; border-radius: 0.75rem; margin-top: 1.5rem;
            text-align: center; display: none; font-size: 0.875rem;
        }
    </style>
</head>
<body>

<div class="glass-card">
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-[#3f2b96] mb-2">Admin Login</h1>
        <p class="text-gray-500 italic uppercase text-[10px] tracking-widest">OACS Admin System</p>
    </div>

    <form id="loginForm" class="space-y-5">
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Username</label>
            <input type="text" id="username" class="form-input" placeholder="Enter Username" required>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Password</label>
            <input type="password" id="password" class="form-input" placeholder="Enter Password" required>
        </div>

        <button type="submit" class="btn-primary">LOGIN</button>
    </form>

    <div id="statusMsg" class="message-box"></div>

    <div class="mt-8 text-center text-sm text-gray-600">
        Don't have an account? 
        <a href="register.php" class="text-[#3f2b96] font-bold hover:underline">Register Now</a>
    </div>
</div>

<script>
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const msg = document.getElementById('statusMsg');
        const user = document.getElementById('username').value;
        const pass = document.getElementById('password').value;

        let formData = new FormData();
        formData.append('ajax_login', '1');
        formData.append('username', user);
        formData.append('password', pass);

        fetch('login.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            msg.style.display = "block";
            if (data.status === "success") {
                msg.textContent = "Success! Redirecting to Dashboard...";
                msg.className = "message-box bg-green-100 text-green-800";
                setTimeout(() => window.location.href = 'index.php', 1200);
            } else {
                msg.textContent = data.message;
                msg.className = "message-box bg-red-100 text-red-800";
            }
        })
        .catch(error => {
            msg.style.display = "block";
            msg.textContent = "Server error! Please try again.";
            msg.className = "message-box bg-red-100 text-red-800";
        });
    });
</script>

</body>
</html>