// Inside edit_seat.php
if ($_POST) {
    $zone = $_POST['zone'];
    $feature = $_POST['feature'];
    $id = $_GET['seat_id'];
    
    $conn->query("UPDATE SEAT SET zone='$zone', feature='$feature' WHERE seat_id=$id");
    header("Location: admin.php?status=updated");
}