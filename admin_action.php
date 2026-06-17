<?php
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];
    if ($action == 'add_seat') {
        $conn->query("INSERT INTO SEAT (status) VALUES ('Available')");
    }
    if ($action == 'reset_all') {
        $conn->query("UPDATE SEAT SET status = 'Available'");
        $conn->query("DELETE FROM RESERVATION"); 
    }
    header("Location: admin.php"); // Jumps back to the dashboard
    exit();
}

if (isset($_GET['action']) && $_GET['action'] == 'delete_seat') {
    $id = $_GET['id'];
    $conn->query("DELETE FROM SEAT WHERE seat_id = $id");
    header("Location: admin.php"); // Jumps back to the dashboard
    exit();
}
?>