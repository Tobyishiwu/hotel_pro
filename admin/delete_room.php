<?php
session_start();
include '../includes/db_config.php';

if (!isset($_SESSION['admin_id'])) { exit; }

if (isset($_GET['id'])) {
    $id = (int)$GET['id'];
    
    // Modern Safety: Check if the room has active bookings before deleting
    $check = $conn->query("SELECT id FROM bookings WHERE room_id = $id AND booking_status != 'Cancelled'");
    
    if ($check->num_rows > 0) {
        echo "<script>alert('Cannot delete! This room has active bookings.'); window.location.href='rooms.php';</script>";
    } else {
        $conn->query("DELETE FROM rooms WHERE id = $id");
        header("Location: rooms.php?msg=deleted");
    }
}
?>