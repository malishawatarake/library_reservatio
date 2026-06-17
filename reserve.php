<?php
include 'db_connect.php';

if(isset($_POST['seat_id']) && isset($_POST['student_id'])) {
    $seat_id = $_POST['seat_id'];
    $student_id = $_POST['student_id'];
    $date = date('Y-m-d');
    $time = date('H:i:s');

    // Step 1: Check availability (Sequence Diagram: Check Seat Availability)
    $check = $conn->query("SELECT status FROM SEAT WHERE seat_id = $seat_id");
    $row = $check->fetch_assoc();

    if($row['status'] == 'Available') {
        // Step 2: Reserve (Sequence Diagram: Save Reservation)
        $conn->query("UPDATE SEAT SET status = 'Reserved' WHERE seat_id = $seat_id");
        $conn->query("INSERT INTO RESERVATION (student_id, seat_id, res_date, res_time) 
                      VALUES ($student_id, $seat_id, '$date', '$time')");
        echo "Reservation Successful!";
    } else {
        echo "Error: Seat already taken.";
    }
}
?>