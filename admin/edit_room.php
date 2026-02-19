<?php
session_start();
include '../includes/db_config.php';

if (!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit; }

// 1. Get Room Details
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $room_query = $conn->query("SELECT * FROM rooms WHERE id = $id");
    $room = $room_query->fetch_assoc();
    
    if (!$room) { die("Room not found."); }
}

// 2. Handle the Update Logic
if (isset($_POST['update_room'])) {
    $room_num = $_POST['room_number'];
    $type_id = $_POST['type_id'];
    $status = $_POST['status'];
    $room_id = $_POST['room_id'];

    $stmt = $conn->prepare("UPDATE rooms SET room_number = ?, type_id = ?, status = ? WHERE id = ?");
    $stmt->bind_param("sisi", $room_num, $type_id, $status, $room_id);
    
    if ($stmt->execute()) {
        header("Location: rooms.php?msg=updated");
        exit;
    }
}

// Fetch categories for the dropdown
$types = $conn->query("SELECT * FROM room_types");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Room | Hotel Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; font-family: 'Inter', sans-serif; }
        .edit-card { border: none; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card edit-card">
                <div class="card-body p-5">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3 class="fw-bold mb-0">Edit Room Details</h3>
                        <a href="rooms.php" class="btn-close"></a>
                    </div>

                    <form method="POST">
                        <input type="hidden" name="room_id" value="<?php echo $room['id']; ?>">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Room Number</label>
                            <input type="text" name="room_number" class="form-control p-2" 
                                   value="<?php echo $room['room_number']; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Category</label>
                            <select name="type_id" class="form-select p-2">
                                <?php while($t = $types->fetch_assoc()): ?>
                                    <option value="<?php echo $t['id']; ?>" <?php echo ($t['id'] == $room['type_id']) ? 'selected' : ''; ?>>
                                        <?php echo $t['type_name']; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Current Status</label>
                            <select name="status" class="form-select p-2">
                                <option value="Available" <?php echo ($room['status'] == 'Available') ? 'selected' : ''; ?>>Available</option>
                                <option value="Occupied" <?php echo ($room['status'] == 'Occupied') ? 'selected' : ''; ?>>Occupied</option>
                                <option value="Cleaning" <?php echo ($room['status'] == 'Cleaning') ? 'selected' : ''; ?>>Cleaning</option>
                                <option value="Maintenance" <?php echo ($room['status'] == 'Maintenance') ? 'selected' : ''; ?>>Maintenance</option>
                            </select>
                        </div>

                        <button type="submit" name="update_room" class="btn btn-dark w-100 py-2 fw-bold">Update Room</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>