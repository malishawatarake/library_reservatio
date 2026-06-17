<?php
// Start session at the very beginning of every page load
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = "localhost";
$user = "root";
$pass = "malisha2980";
$db   = "library_reservation";

$conn = new mysqli($host, $user, $pass, $db);

// ... after $conn = new mysqli(...)

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 1. Force PHP to your local timezone (e.g., 'Asia/Singapore' or 'Asia/Manila')
date_default_timezone_set('Asia/Singapore'); 

// 2. Force MySQL to match PHP's time
$conn->query("SET time_zone = '+08:00'"); 

// --- NOW run the auto-release logic ---
$updateSeats = "UPDATE SEAT SET status = 'Available' 
                WHERE seat_id IN (
                    SELECT seat_id FROM RESERVATION 
                    WHERE start_timestamp < NOW() - INTERVAL 1 HOUR
                )";
$conn->query($updateSeats);

$deleteExpired = "DELETE FROM RESERVATION 
                  WHERE start_timestamp < NOW() - INTERVAL 1 HOUR";
$conn->query($deleteExpired);
?>