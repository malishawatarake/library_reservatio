<?php
session_start();
include 'db_connect.php';

// Security: Only admins can change AI settings
if ($_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_val = (int)$_POST['new_threshold'];
    
    $stmt = $conn->prepare("UPDATE SETTINGS SET setting_value = ? WHERE setting_key = 'capacity_threshold'");
    $stmt->bind_param("i", $new_val);
    
    if ($stmt->execute()) {
        header("Location: admin.php?system_status=protocol_updated");
    } else {
        header("Location: admin.php?system_status=error");
    }
    exit();
}
?>