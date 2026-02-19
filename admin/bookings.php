<?php
session_start();
include '../includes/db_config.php';

// Security Check
if (!isset($_SESSION['admin_id'])) { 
    header("Location: login.php"); 
    exit; 
}

// --- ACTION LOGIC ---
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $action = $_GET['action'];

    if ($action == 'checkin') {
        $conn->query("UPDATE bookings SET booking_status = 'CheckedIn' WHERE id = $id");
        $conn->query("UPDATE rooms SET status = 'Occupied' WHERE id = (SELECT room_id FROM bookings WHERE id = $id)");
    } 
    elseif ($action == 'checkout') {
        $conn->query("UPDATE bookings SET booking_status = 'CheckedOut' WHERE id = $id");
        $conn->query("UPDATE rooms SET status = 'Cleaning' WHERE id = (SELECT room_id FROM bookings WHERE id = $id)");
    } 
    elseif ($action == 'pay') {
        $conn->query("UPDATE bookings SET payment_status = 'Paid' WHERE id = $id");
    } 
    elseif ($action == 'cancel') {
        $conn->query("UPDATE bookings SET booking_status = 'Cancelled' WHERE id = $id");
        $conn->query("UPDATE rooms SET status = 'Available' WHERE id = (SELECT room_id FROM bookings WHERE id = $id)");
    }
    
    header("Location: bookings.php?msg=success");
    exit;
}

// --- FETCH DATA ---
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$query = "SELECT b.*, r.room_number, rt.type_name, rt.base_price 
          FROM bookings b 
          LEFT JOIN rooms r ON b.room_id = r.id 
          LEFT JOIN room_types rt ON r.type_id = rt.id 
          WHERE b.guest_name LIKE '%$search%' OR b.booking_reference LIKE '%$search%'
          ORDER BY b.created_at DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservations Manager | Hotel Pro 2026</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root { --sidebar-width: 260px; --slate-900: #0f172a; }
        body { background-color: #f1f5f9; font-family: 'Inter', sans-serif; }

        /* Sidebar Styling */
        .sidebar { 
            width: var(--sidebar-width); height: 100vh; position: fixed; 
            background: var(--slate-900); color: white; z-index: 1000;
        }
        .sidebar-link { 
            display: flex; align-items: center; padding: 12px 20px; 
            color: #94a3b8; text-decoration: none; border-radius: 8px; margin: 4px 15px;
        }
        .sidebar-link:hover, .sidebar-link.active { background: #1e293b; color: white; }
        
        /* Layout */
        .main-content { margin-left: var(--sidebar-width); padding: 40px; }
        .table-container { background: white; border-radius: 16px; box-shadow: 0 4px 12px rgba(0,0,0,0.03); border: none; }
        .status-badge { font-size: 0.7rem; padding: 5px 12px; border-radius: 50px; font-weight: 600; }
        .search-input { border-radius: 10px; border: 1px solid #e2e8f0; padding: 10px 20px; }
    </style>
</head>
<body>

<aside class="sidebar shadow">
    <div class="p-4 mb-3">
        <h3 class="fw-bold text-white mb-0">HOTEL<span class="text-primary">PRO</span></h3>
        <small class="text-muted opacity-75">Admin v2.1</small>
    </div>
    <nav>
        <a href="dashboard.php" class="sidebar-link"><i class="bi bi-grid-1x2 me-3"></i> Dashboard</a>
        <a href="bookings.php" class="sidebar-link active"><i class="bi bi-calendar-event me-3"></i> Reservations</a>
        <a href="rooms.php" class="sidebar-link"><i class="bi bi-door-open me-3"></i> Room Inventory</a>
        <hr class="mx-4 text-secondary">
        <a href="../index.php" class="sidebar-link"><i class="bi bi-globe me-3"></i> Public Site</a>
        <a href="logout.php" class="sidebar-link text-danger mt-4"><i class="bi bi-box-arrow-left me-3"></i> Sign Out</a>
    </nav>
</aside>

<main class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark">Guest Reservations</h2>
            <p class="text-muted mb-0">Live booking management and front-desk controls.</p>
        </div>
        <form action="" method="GET" class="d-flex shadow-sm rounded-3 overflow-hidden">
            <input type="text" name="search" class="form-control border-0 search-input" placeholder="Search Guest or Ref..." value="<?php echo htmlspecialchars($search); ?>">
            <button class="btn btn-primary px-3" type="submit"><i class="bi bi-search"></i></button>
        </form>
    </div>

    <div class="card table-container overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-muted small text-uppercase">
                    <tr>
                        <th class="ps-4 py-3 border-0">Reference</th>
                        <th class="border-0">Guest Details</th>
                        <th class="border-0">Room</th>
                        <th class="border-0">Stay Duration</th>
                        <th class="border-0">Payment</th>
                        <th class="border-0">Status</th>
                        <th class="border-0 text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td class="ps-4">
                            <span class="d-block fw-bold text-dark">#<?php echo $row['booking_reference']; ?></span>
                            <small class="text-muted"><?php echo date('d M, Y', strtotime($row['created_at'])); ?></small>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark"><?php echo $row['guest_name']; ?></div>
                            <small class="text-muted"><?php echo $row['guest_phone']; ?></small>
                        </td>
                        <td>
                            <span class="badge bg-light text-primary border mb-1">Room <?php echo $row['room_number']; ?></span>
                            <small class="d-block text-muted" style="font-size: 0.7rem;"><?php echo $row['type_name']; ?></small>
                        </td>
                        <td>
                            <div class="small fw-medium">In: <?php echo $row['check_in']; ?></div>
                            <div class="small text-muted">Out: <?php echo $row['check_out']; ?></div>
                        </td>
                        <td>
                            <?php if($row['payment_status'] == 'Paid'): ?>
                                <span class="text-success small fw-bold"><i class="bi bi-check-circle-fill"></i> PAID</span>
                            <?php else: ?>
                                <a href="bookings.php?action=pay&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-warning fw-bold py-0" style="font-size: 0.65rem;">MARK PAID</a>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php 
                                $s = $row['booking_status'];
                                $badgeClass = ($s == 'Confirmed') ? 'bg-primary-subtle text-primary' : 
                                             (($s == 'CheckedIn') ? 'bg-success-subtle text-success' : 
                                             (($s == 'CheckedOut') ? 'bg-secondary-subtle text-secondary' : 'bg-danger-subtle text-danger'));
                            ?>
                            <span class="status-badge <?php echo $badgeClass; ?>"><?php echo strtoupper($s); ?></span>
                        </td>
                        <td class="text-end pe-4">
                            <div class="btn-group shadow-sm">
                                <?php if($s != 'Cancelled'): ?>
                                <a href="receipt.php?id=<?php echo $row['id']; ?>" target="_blank" class="btn btn-white border btn-sm text-muted" title="Print">
                                    <i class="bi bi-printer"></i>
                                </a>
                                <?php endif; ?>

                                <?php if($s == 'Confirmed'): ?>
                                    <a href="bookings.php?action=checkin&id=<?php echo $row['id']; ?>" class="btn btn-dark btn-sm px-3">Check-In</a>
                                    <a href="bookings.php?action=cancel&id=<?php echo $row['id']; ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Cancel?')"><i class="bi bi-x"></i></a>
                                <?php endif; ?>

                                <?php if($s == 'CheckedIn'): ?>
                                    <a href="bookings.php?action=checkout&id=<?php echo $row['id']; ?>" class="btn btn-success btn-sm px-3" onclick="return confirm('Confirm Checkout?')">Check-Out</a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>