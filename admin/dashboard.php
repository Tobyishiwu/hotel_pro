<?php
session_start();
include '../includes/db_config.php';

// Security: Ensure only logged-in admins can access
if (!isset($_SESSION['admin_id'])) { 
    header("Location: login.php"); 
    exit; 
}

// Helper to determine active sidebar link
$current_page = basename($_SERVER['PHP_SELF']);

// --- 1. REAL-TIME KPI FETCHING ---
$total_rooms = $conn->query("SELECT COUNT(*) as count FROM rooms")->fetch_assoc()['count'];
$occupied = $conn->query("SELECT COUNT(*) as count FROM rooms WHERE status = 'Occupied'")->fetch_assoc()['count'];
$cleaning = $conn->query("SELECT COUNT(*) as count FROM rooms WHERE status = 'Cleaning'")->fetch_assoc()['count'];
$occupancy_rate = ($total_rooms > 0) ? round(($occupied / $total_rooms) * 100) : 0;

$rev_query = $conn->query("SELECT SUM(rt.base_price) as total FROM bookings b 
                           JOIN rooms r ON b.room_id = r.id 
                           JOIN room_types rt ON r.type_id = rt.id 
                           WHERE b.payment_status = 'Paid'");
$total_revenue = $rev_query->fetch_assoc()['total'] ?? 0;

$recent_bookings = $conn->query("SELECT b.*, r.room_number FROM bookings b 
                                 JOIN rooms r ON b.room_id = r.id 
                                 ORDER BY b.created_at DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Executive Dashboard | Hotel Pro 2026</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        :root { --sidebar-width: 260px; --slate-900: #0f172a; --primary-blue: #2563eb; }
        body { background-color: #f1f5f9; font-family: 'Inter', sans-serif; overflow-x: hidden; }

        .sidebar { 
            width: var(--sidebar-width); height: 100vh; position: fixed; 
            background: var(--slate-900); color: white; z-index: 1000;
        }
        .sidebar-link { 
            display: flex; align-items: center; padding: 12px 20px; 
            color: #94a3b8; text-decoration: none; border-radius: 8px; margin: 4px 15px;
            transition: 0.2s;
        }
        .sidebar-link:hover, .sidebar-link.active { background: #1e293b; color: white; }
        .main-content { margin-left: var(--sidebar-width); padding: 40px; }
        .glass-card { background: white; border: none; border-radius: 16px; box-shadow: 0 4px 12px rgba(0,0,0,0.03); }
        .kpi-card { border-left: 4px solid transparent; }
        .progress { height: 6px; border-radius: 10px; background: #e2e8f0; }
        
        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); }
            .main-content { margin-left: 0; padding: 20px; }
        }
    </style>
</head>
<body>

<aside class="sidebar shadow">
    <div class="p-4 mb-3">
        <h3 class="fw-bold text-white mb-0">HOTEL<span class="text-primary">PRO</span></h3>
        <small class="text-muted opacity-75">Admin v2.1</small>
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
    <header class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="fw-bold text-dark mb-1">Executive Overview</h2>
            <p class="text-muted mb-0">Welcome back, <span class="fw-semibold"><?php echo $_SESSION['admin_name']; ?></span></p>
        </div>
        <div class="d-flex align-items-center bg-white p-2 rounded-pill shadow-sm px-4">
            <div class="text-end me-3">
                <h6 class="mb-0 fw-bold"><?php echo date('H:i'); ?></h6>
                <small class="text-muted"><?php echo date('D, M d'); ?></small>
            </div>
            <i class="bi bi-clock-history text-primary fs-4"></i>
        </div>
    </header>

    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card glass-card kpi-card p-3 border-primary">
                <small class="text-muted fw-bold">OCCUPANCY RATE</small>
                <div class="d-flex align-items-end justify-content-between mt-2">
                    <h3 class="mb-0 fw-bold"><?php echo $occupancy_rate; ?>%</h3>
                    <span class="badge bg-primary-subtle text-primary">+2.4%</span>
                </div>
                <div class="progress mt-3">
                    <div class="progress-bar bg-primary" style="width: <?php echo $occupancy_rate; ?>%"></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card glass-card kpi-card p-3 border-success">
                <small class="text-muted fw-bold">PAID REVENUE</small>
                <h3 class="mt-2 fw-bold text-success">₦<?php echo number_format($total_revenue, 0); ?></h3>
                <small class="text-muted"><i class="bi bi-shield-check"></i> Verified Income</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card glass-card kpi-card p-3 border-warning">
                <small class="text-muted fw-bold">DIRTY ROOMS</small>
                <h3 class="mt-2 fw-bold text-warning"><?php echo $cleaning; ?></h3>
                <small class="text-muted">Pending Housekeeping</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card glass-card kpi-card p-3 border-info">
                <small class="text-muted fw-bold">VACANT READY</small>
                <h3 class="mt-2 fw-bold text-info"><?php echo ($total_rooms - $occupied - $cleaning); ?></h3>
                <small class="text-muted">Instantly Bookable</small>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-8">
            <div class="card glass-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0">Occupancy Forecast</h5>
                    <select class="form-select form-select-sm w-auto">
                        <option>Last 7 Days</option>
                        <option>Last 30 Days</option>
                    </select>
                </div>
                <canvas id="occupancyChart" height="280"></canvas>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card glass-card p-4 h-100">
                <h5 class="fw-bold mb-4">Recent Bookings</h5>
                <div class="list-group list-group-flush">
                    <?php while($row = $recent_bookings->fetch_assoc()): ?>
                    <div class="list-group-item px-0 py-3 border-0 border-bottom">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="d-block fw-bold small text-dark"><?php echo $row['guest_name']; ?></span>
                                <small class="text-muted"><?php echo date('h:i A', strtotime($row['created_at'])); ?> • Room <?php echo $row['room_number']; ?></small>
                            </div>
                            <span class="badge rounded-pill bg-light text-primary border">New</span>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
                <a href="bookings.php" class="btn btn-outline-primary btn-sm mt-4 w-100 py-2">Open All Reservations</a>
            </div>
        </div>
    </div>
</main>

<script>
const ctx = document.getElementById('occupancyChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
        datasets: [{
            label: 'Check-ins',
            data: [12, 19, 15, 25, 32, 45, 28],
            borderColor: '#2563eb',
            backgroundColor: 'rgba(37, 99, 235, 0.05)',
            tension: 0.4,
            fill: true,
            pointRadius: 4,
            borderWidth: 3
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { grid: { display: false }, beginAtZero: true },
            x: { grid: { display: false } }
        }
    }
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>