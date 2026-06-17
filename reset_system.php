<?php
session_start();
include 'db_connect.php';

// --- SECURITY GATE ---
// Prevents random users or guests from hitting this URL to wipe your data
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit("UNAUTHORIZED_ACCESS");
}

// --- ATOMIC OPERATIONS ---
// We use a multi-query approach to ensure the system is truly "Zeroed"
$resetSeats = $conn->query("UPDATE SEAT SET status = 'Available'");
$clearLogs = $conn->query("DELETE FROM RESERVATION");

if ($resetSeats && $clearLogs) {
    // Redirect with a success flag to show a notification on the admin page
    header("Location: admin.php?system_status=reset_complete");
} else {
    // Redirect with an error flag if the SQL fails
    header("Location: admin.php?system_status=error");
}
exit();
?>