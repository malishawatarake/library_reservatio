<?php
include 'db_connect.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    // Admin only can delete seats from the SEAT table
    $conn->query("DELETE FROM SEAT WHERE seat_id = $id");
}

// Redirect back to admin dashboard
header("Location: admin.php");
exit();
?>