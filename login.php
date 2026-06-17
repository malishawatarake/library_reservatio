<?php
include 'db_connect.php'; // session_start() is already inside db_connect.php

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Changed $user to $student_code to match new security protocol
    $student_code = $_POST['student_code'];
    $pass = isset($_POST['password']) ? $_POST['password'] : '';

    // Prepared Statement checking for the unique Student Code
    $stmt = $conn->prepare("SELECT * FROM USERS WHERE student_code = ?");
    $stmt->bind_param("s", $student_code);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Admin logic: still requires a password
        if ($row['role'] == 'admin') {
            if ($pass == $row['password']) {
                $_SESSION['user_id'] = $row['user_id'];
                $_SESSION['username'] = $row['username']; 
                $_SESSION['student_code'] = $row['student_code'];
                $_SESSION['role'] = 'admin';
                header("Location: admin.php");
                exit();
            } else {
                $error = "AUTH_ERR: ADMIN_PASSCODE_INVALID";
            }
        } else {
            // Student Login: Accountability via Student ID
            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['username'] = $row['username']; 
            $_SESSION['student_code'] = $row['student_code'];
            $_SESSION['role'] = 'student';
            header("Location: index.php");
            exit();
        }
    } else {
        $error = "AUTH_ERR: IDENTITY_CODE_NOT_RECOGNIZED";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>FutureLib | Secure Access</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { 
            display: flex; justify-content: center; align-items: center; 
            height: 100vh; margin: 0; overflow: hidden;
            background: radial-gradient(circle at center, #1e293b, #0f172a);
        }
        .login-card { 
            background: rgba(30, 41, 59, 0.7); backdrop-filter: blur(15px);
            padding: 40px; border-radius: 20px; border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 0 40px rgba(0, 0, 0, 0.5); width: 350px; text-align: center;
        }
        h3 { color: #38bdf8; text-transform: uppercase; letter-spacing: 4px; margin-bottom: 30px; }
        input { 
            width: 100%; padding: 14px; margin: 12px 0; background: rgba(0, 0, 0, 0.4); 
            border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 8px; color: #38bdf8;
            font-family: 'Courier New', monospace; outline: none;
        }
        button { 
            width: 100%; padding: 14px; background: transparent; color: #38bdf8; 
            border: 1px solid #38bdf8; border-radius: 8px; cursor: pointer; 
            font-weight: bold; text-transform: uppercase; margin-top: 20px;
        }
        button:hover { background: #38bdf8; color: #0f172a; box-shadow: 0 0 20px #38bdf8; }
        .error { color: #fb7185; font-size: 0.8em; margin-bottom: 15px; font-family: monospace; }
        .register-link { font-size: 0.75em; margin-top: 25px; display: block; color: rgba(255,255,255,0.4); text-decoration: none; }
    </style>
</head>
<body>

<div class="login-card">
    <div style="font-size: 0.6em; color: rgba(56,189,248,0.5); text-align: left;">SECURE_AUTH_v3.0</div>
    <h3>Identity Terminal</h3>
    
    <?php if($error) echo "<div class='error'>$error</div>"; ?>

    <form method="POST">
        <input type="text" name="student_code" placeholder="STUDENT_ID_CODE" required autocomplete="off">
        
        <div id="adminPassword" style="display:none;">
            <input type="password" name="password" placeholder="ADMIN_PASSCODE">
        </div>
        
        <button type="submit">Initialize Link</button>
    </form>

    <div style="margin-top: 20px;">
        <a href="register.php" class="register-link">Register New Student ID</a>
    </div>
</div>

<script>
    // Show password field if ID contains 'admin' string
    document.querySelector('input[name="student_code"]').addEventListener('input', function() {
        let passDiv = document.getElementById('adminPassword');
        if(this.value.toLowerCase().includes('admin')) {
            passDiv.style.display = 'block';
        } else {
            passDiv.style.display = 'none';
        }
    });
</script>

</body>
</html>