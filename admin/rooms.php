<?php
session_start();
include '../includes/db_config.php';

if (!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit; }

// Helper to determine active sidebar link
$current_page = basename($_SERVER['PHP_SELF']);

// --- 1. HANDLE ADD NEW ROOM ---
if (isset($_POST['add_room'])) {
    $room_number = $conn->real_escape_string($_POST['room_number']);
    $type_id = (int)$_POST['type_id'];
    $status = 'Available';
    
    $conn->query("INSERT INTO rooms (room_number, type_id, status) VALUES ('$room_number', $type_id, '$status')");
    header("Location: rooms.php?msg=added");
    exit;
}

// --- 2. HANDLE STATUS UPDATES ---
if (isset($_GET['update_status']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $new_status = $conn->real_escape_string($_GET['update_status']);
    $conn->query("UPDATE rooms SET status = '$new_status' WHERE id = $id");
    header("Location: rooms.php?msg=updated");
    exit;
}

// --- 3. FETCH DATA ---
$room_types = $conn->query("SELECT * FROM room_types");
$rooms = $conn->query("SELECT r.*, rt.type_name, rt.base_price FROM rooms r JOIN room_types rt ON r.type_id = rt.id ORDER BY r.room_number ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Inventory | Hotel Pro 2026</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root { --sidebar-width: 260px; --slate-900: #0f172a; }
        body { background-color: #f1f5f9; font-family: 'Inter', sans-serif; }
        .sidebar { width: var(--sidebar-width); height: 100vh; position: fixed; background: var(--slate-900); color: white; z-index: 1000; }
        .sidebar-link { display: flex; align-items: center; padding: 12px 20px; color: #94a3b8; text-decoration: none; border-radius: 8px; margin: 4px 15px; transition: 0.2s; }
        .sidebar-link:hover, .sidebar-link.active { background: #1e293b; color: white; }
        .main-content { margin-left: var(--sidebar-width); padding: 40px; }
        .room-card { background: white; border-radius: 15px; border: none; transition: 0.3s transform; }
        .room-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
        .status-dot { height: 10px; width: 10px; border-radius: 50%; display: inline-block; margin-right: 5px; }
    </style>
</head>
<body>

<aside class="sidebar shadow">
    <div class="p-4 mb-3">
        <h3 class="fw-bold text-white mb-0">HOTEL<span class="text-primary">PRO</span></h3>
        <small class="text-muted">Admin v2.1</small>
    </div>
    <nav>
        <a href="dashboard.php" class="sidebar-link <?= ($current_page == 'dashboard.php') ? 'active' : '' ?>">
            <i class="bi bi-grid-1x2 me-3"></i> Dashboard
        </a>
        <a href="bookings.php" class="sidebar-link <?= ($current_page == 'bookings.php') ? 'active' : '' ?>">
            <i class="bi bi-calendar-event me-3"></i> Reservations
        </a>
        <a href="rooms.php" class="sidebar-link <?= ($current_page == 'rooms.php') ? 'active' : '' ?>">
            <i class="bi bi-door-open me-3"></i> Room Inventory
        </a>
        <a href="room_types.php" class="sidebar-link <?= ($current_page == 'room_types.php') ? 'active' : '' ?>">
            <i class="bi bi-tags me-3"></i> Pricing Tiers
        </a>
        <hr class="mx-4 text-secondary">
        <a href="../index.php" class="sidebar-link"><i class="bi bi-globe me-3"></i> Public Site</a>
        <a href="logout.php" class="sidebar-link text-danger mt-4"><i class="bi bi-box-arrow-left me-3"></i> Sign Out</a>
    </nav>
</aside>

<main class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Room Management</h2>
            <p class="text-muted">Inventory tracking and housekeeping controls.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="room_types.php" class="btn btn-outline-secondary px-4 py-2 rounded-pill">
                <i class="bi bi-gear me-2"></i>Edit Pricing
            </a>
            <button class="btn btn-primary px-4 py-2 rounded-pill shadow-sm" data-bs-toggle="modal" data-bs-target="#addRoomModal">
                <i class="bi bi-plus-lg me-2"></i>Add New Room
            </button>
        </div>
    </div>

    <div class="row g-4">
        <?php while($r = $rooms->fetch_assoc()): ?>
        <div class="col-md-3">
            <div class="card room-card p-3 shadow-sm border-top border-4 <?php 
                echo ($r['status'] == 'Available') ? 'border-success' : (($r['status'] == 'Occupied') ? 'border-primary' : 'border-warning'); 
            ?>">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h4 class="fw-bold mb-0">#<?php echo $r['room_number']; ?></h4>
                    <span class="badge bg-light text-dark border small text-uppercase" style="font-size: 0.6rem;">
                        <?php echo $r['type_name']; ?>
                    </span>
                </div>
                
                <p class="text-muted small mb-3">Rate: ₦<?php echo number_format($r['base_price'], 0); ?></p>
                
                <div class="mb-3">
                    <?php if($r['status'] == 'Available'): ?>
                        <span class="text-success small fw-bold"><span class="status-dot bg-success"></span> Available</span>
                    <?php elseif($r['status'] == 'Occupied'): ?>
                        <span class="text-primary small fw-bold"><span class="status-dot bg-primary"></span> Occupied</span>
                    <?php else: ?>
                        <span class="text-warning small fw-bold"><span class="status-dot bg-warning"></span> Cleaning</span>
                    <?php endif; ?>
                </div>

                <div class="pt-2 border-top">
                    <?php if($r['status'] == 'Cleaning'): ?>
                        <a href="rooms.php?update_status=Available&id=<?php echo $r['id']; ?>" class="btn btn-sm btn-success w-100">Mark Ready</a>
                    <?php elseif($r['status'] == 'Available'): ?>
                        <button class="btn btn-sm btn-outline-secondary w-100" disabled>Ready</button>
                    <?php else: ?>
                        <button class="btn btn-sm btn-outline-light text-muted w-100" disabled>In Use</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</main>

<div class="modal fade" id="addRoomModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="POST">
            <div class="modal-header border-0">
                <h5 class="fw-bold">Register New Room</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Room Number</label>
                    <input type="text" name="room_number" class="form-control" placeholder="e.g. 101" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Room Category</label>
                    <select name="type_id" class="form-select" required>
                        <option value="">Select Category...</option>
                        <?php 
                        $room_types->data_seek(0);
                        while($t = $room_types->fetch_assoc()): 
                        ?>
                            <option value="<?php echo $t['id']; ?>"><?php echo $t['type_name']; ?> (₦<?php echo number_format($t['base_price']); ?>)</option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="submit" name="add_room" class="btn btn-primary w-100 py-2">Save Room</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>