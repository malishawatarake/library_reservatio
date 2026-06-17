<?php
include 'db_connect.php'; // session_start() is already inside db_connect.php

$msg = "";
$status = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Capturing both the Student ID (unique identifier) and a Display Name
    $student_code = $_POST['student_code']; 
    $username = $_POST['username'];
    $password = $_POST['password']; // Adding a password field for security

    // 1. Prepared Statement to check if the STUDENT_ID already exists
    // This prevents misuse and identity squatting as requested by the lecturer
    $stmt = $conn->prepare("SELECT * FROM USERS WHERE student_code = ?");
    $stmt->bind_param("s", $student_code);
    $stmt->execute();
    $check = $stmt->get_result();
    
    if ($check->num_rows == 0) {
        // 2. Insert the professional identity with student role
        $insert = $conn->prepare("INSERT INTO USERS (student_code, username, password, role) VALUES (?, ?, ?, 'student')");
        $insert->bind_param("sss", $student_code, $username, $password);
        
        if ($insert->execute()) {
            $msg = "IDENTITY_CREATED: SUCCESS. <a href='login.php' style='color:#4ade80;'>ACCESS_LOGIN</a>";
            $status = "success";
        } else {
            $msg = "CRITICAL_ERROR: DATABASE_REJECTED_ENTRY";
            $status = "error";
        }
    } else {
        $msg = "CONFLICT_DETECTED: STUDENT_ID_ALREADY_REGISTERED";
        $status = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>FutureLib | Identity Init</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { 
            display: flex; justify-content: center; align-items: center; 
            height: 100vh; margin: 0; overflow: hidden;
            background: radial-gradient(circle at center, #1e293b, #0f172a);
        }
        .register-card { 
            background: rgba(30, 41, 59, 0.7); backdrop-filter: blur(15px);
            padding: 40px; border-radius: 20px; border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 0 40px rgba(0, 0, 0, 0.5); width: 350px; text-align: center;
        }
        h3 { color: #38bdf8; text-transform: uppercase; letter-spacing: 3px; margin-bottom: 25px; }
        input { 
            width: 100%; padding: 14px; margin: 10px 0; background: rgba(0, 0, 0, 0.4); 
            border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 8px; color: #38bdf8;
            font-family: 'Courier New', monospace; outline: none;
        }
        button { 
            width: 100%; padding: 14px; background: transparent; color: #38bdf8; 
            border: 1px solid #38bdf8; border-radius: 8px; cursor: pointer; 
            font-weight: bold; text-transform: uppercase; margin-top: 15px;
        }
        button:hover { background: #38bdf8; color: #0f172a; box-shadow: 0 0 20px #38bdf8; }
        .status-msg { font-size: 0.8em; margin-bottom: 15px; font-family: monospace; padding: 10px; border-radius: 5px; }
        .success { color: #4ade80; border: 1px solid #4ade80; background: rgba(74, 222, 128, 0.1); }
        .error { color: #fb7185; border: 1px solid #fb7185; background: rgba(251, 113, 133, 0.1); }
        .login-link { font-size: 0.75em; margin-top: 20px; display: block; color: rgba(255,255,255,0.4); text-decoration: none; }
    </style>
</head>
<body>

<div class="register-card">
    <div style="font-size: 0.6em; color: rgba(56, 189, 248, 0.5); text-align: left; margin-bottom: 5px; font-family: monospace;">
        IDENTITY_CREATION_MODE // WEB_PORTAL
    </div>
    <h3>Initialize Identity</h3>
    
    <?php if($msg): ?>
        <div class="status-msg <?php echo $status; ?>">
            <?php echo $msg; ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="student_code" placeholder="STUDENT_ID (e.g. KIC-252F-039)" required>
        
        <input type="text" name="username" placeholder="DISPLAY_NAME" required>
        
        <input type="password" name="password" placeholder="SECURITY_PASSCODE" required>
        
        <button type="submit">GENERATE_ACCOUNT</button>
    </form>

    <a href="login.php" class="login-link">Existing identity? Access terminal</a>
</div>

</body>
</html>