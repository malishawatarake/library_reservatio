<?php
include 'db_connect.php'; 

$user_id = $_SESSION['user_id']; 
$seat_id = isset($_GET['seat_id']) ? (int)$_GET['seat_id'] : null;

if ($seat_id && $user_id) {
    
    // 1. LIMIT CHECK: Ensures accountability (One student = One seat)
    $limitCheck = $conn->query("SELECT * FROM RESERVATION WHERE user_id = $user_id");
    
    if ($limitCheck->num_rows > 0) {
        echo "<script>
                alert('PROTOCOL_ERROR: This Student ID is already linked to an active session.'); 
                window.location.href='index.php';
              </script>";
        exit();
    }

    // 2. STATUS CHECK: Real-time availability verification
    $checkSeat = $conn->query("SELECT status FROM SEAT WHERE seat_id = $seat_id");
    $row = $checkSeat->fetch_assoc();

    if ($row && $row['status'] == 'Available') {
        
        // 3. TRANSACTION: Link User ID to Seat ID with a timestamp
        $sql = "INSERT INTO RESERVATION (user_id, seat_id, start_timestamp) 
                VALUES ($user_id, $seat_id, NOW())";

        if ($conn->query($sql) === TRUE) {
            // 4. UPDATE: Mark hardware as engaged
            $conn->query("UPDATE SEAT SET status = 'Reserved' WHERE seat_id = $seat_id");
            
            header("Location: index.php?msg=success");
            exit();
        } else {
            echo "SYSTEM_CRITICAL_ERROR: " . $conn->error;
        }
    } else {
        echo "<script>alert('UNIT_OFFLINE: Seat already engaged!'); window.location.href='index.php';</script>";
    }
} else {
    echo "ACCESS_DENIED: Unauthorized session detected.";
}
?>