<?php
include 'db_connect.php';

// Logic to add a seat
$conn->query("INSERT INTO SEAT (status) VALUES ('Available')");

// Go back to the dashboard
header("Location: admin.php");
exit();
?>