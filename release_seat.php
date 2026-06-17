<?php
session_start();
include 'db_connect.php';

// Security check: Only admins can manually release units
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

if (isset($_GET['seat_id'])) {
    $seat_id = intval($_GET['seat_id']);
    
    // Step 1: Remove the reservation record for this specific unit
    $conn->query("DELETE FROM RESERVATION WHERE seat_id = $seat_id");
    
    // Step 2: Set the hardware status back to Available
    $conn->query("UPDATE SEAT SET status = 'Available' WHERE seat_id = $seat_id");
    
    // Redirect back to admin panel with a success flag
    header("Location: admin.php?system_status=unit_released");
} else {
    header("Location: admin.php");
}
exit();
?>