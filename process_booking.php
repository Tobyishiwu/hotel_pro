<?php
include 'includes/db_config.php';

if (isset($_POST['submit_booking'])) {
    $type_id = $_POST['type_id'];
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    $guest_name = $_POST['guest_name'];
    $guest_email = $_POST['guest_email'];
    $guest_phone = $_POST['guest_phone'];

    // SQL Logic: Find a room of this type that DOES NOT have overlapping bookings
    $query = "SELECT r.id FROM rooms r 
              WHERE r.type_id = ? 
              AND r.status = 'Available'
              AND r.id NOT IN (
                  SELECT b.room_id FROM bookings b 
                  WHERE b.booking_status != 'Cancelled'
                  AND NOT (b.check_out <= ? OR b.check_in >= ?)
              ) LIMIT 1";

    $stmt = $conn->prepare($query);
    $stmt->bind_param("iss", $type_id, $check_in, $check_out);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $room = $result->fetch_assoc();
        $room_id = $room['id'];
        $ref = "BK-" . strtoupper(uniqid());

        // Insert the booking
        $insert = $conn->prepare("INSERT INTO bookings (booking_reference, guest_name, guest_email, guest_phone, room_id, check_in, check_out) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $insert->bind_param("ssssiss", $ref, $guest_name, $guest_email, $guest_phone, $room_id, $check_in, $check_out);
        
        if ($insert->execute()) {
            echo "<script>alert('Success! Your Reference: $ref'); window.location.href='index.php';</script>";
        }
    } else {
        echo "<script>alert('Sorry, no rooms available for these dates.'); window.history.back();</script>";
    }
}
?>