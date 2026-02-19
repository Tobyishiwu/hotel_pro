<?php
session_start();
include '../includes/db_config.php';

if (!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit; }

// --- 1. HANDLE ADD/UPDATE CATEGORY ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_type'])) {
    $name = $conn->real_escape_string($_POST['type_name']);
    $price = (float)$_POST['base_price'];
    $desc = $conn->real_escape_string($_POST['description']);
    
    // Simple logic: if ID exists, update. Otherwise, insert.
    if (!empty($_POST['type_id'])) {
        $id = (int)$_POST['type_id'];
        $conn->query("UPDATE room_types SET type_name='$name', base_price=$price, description='$desc' WHERE id=$id");
    } else {
        $conn->query("INSERT INTO room_types (type_name, base_price, description) VALUES ('$name', $price, '$desc')");
    }
    header("Location: room_types.php?msg=success");
    exit;
}

// --- 2. FETCH DATA ---
$types = $conn->query("SELECT * FROM room_types ORDER BY base_price DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pricing & Categories | Hotel Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root { --sidebar-width: 260px; --slate-900: #0f172a; }
        body { background-color: #f1f5f9; font-family: 'Inter', sans-serif; }
        .sidebar { width: var(--sidebar-width); height: 100vh; position: fixed; background: var(--slate-900); color: white; }
        .sidebar-link { display: flex; align-items: center; padding: 12px 20px; color: #94a3b8; text-decoration: none; border-radius: 8px; margin: 4px 15px; }
        .sidebar-link.active { background: #1e293b; color: white; }
        .main-content { margin-left: var(--sidebar-width); padding: 40px; }
        .price-tag { font-size: 1.25rem; font-weight: 700; color: #2563eb; }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="p-4 mb-3">
        <h3 class="fw-bold text-white mb-0">HOTEL<span class="text-primary">PRO</span></h3>
        <small class="text-muted">Admin v2.1</small>
    </div>
    <nav>
        <a href="dashboard.php" class="sidebar-link"><i class="bi bi-grid-1x2 me-3"></i> Dashboard</a>
        <a href="bookings.php" class="sidebar-link"><i class="bi bi-calendar-event me-3"></i> Reservations</a>
        <a href="rooms.php" class="sidebar-link"><i class="bi bi-door-open me-3"></i> Room Inventory</a>
        <a href="room_types.php" class="sidebar-link active"><i class="bi bi-tags me-3"></i> Pricing Tiers</a>
        <hr class="mx-4 text-secondary">
        <a href="../index.php" class="sidebar-link"><i class="bi bi-globe me-3"></i> Public Site</a>
        <a href="logout.php" class="sidebar-link text-danger mt-4"><i class="bi bi-box-arrow-left me-3"></i> Sign Out</a>
    </nav>
</aside>

<main class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Pricing Tiers</h2>
            <p class="text-muted">Manage room categories and night rates.</p>
        </div>
        <button class="btn btn-primary px-4 rounded-pill" data-bs-toggle="modal" data-bs-target="#typeModal">
            <i class="bi bi-plus-circle me-2"></i>New Tier
        </button>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3">Category Name</th>
                            <th>Description</th>
                            <th>Base Rate</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($t = $types->fetch_assoc()): ?>
                        <tr>
                            <td class="ps-4 fw-bold text-dark"><?php echo $t['type_name']; ?></td>
                            <td class="text-muted small w-50"><?php echo $t['description']; ?></td>
                            <td class="price-tag">₦<?php echo number_format($t['base_price']); ?></td>
                            <td class="text-end pe-4">
                                <button class="btn btn-sm btn-outline-dark" 
                                        onclick="editType(<?php echo $t['id']; ?>, '<?php echo $t['type_name']; ?>', <?php echo $t['base_price']; ?>, '<?php echo $t['description']; ?>')">
                                    Edit
                                </button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<div class="modal fade" id="typeModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="POST">
            <div class="modal-header border-0">
                <h5 class="fw-bold" id="modalTitle">Manage Room Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="type_id" id="type_id">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Tier Name</label>
                    <input type="text" name="type_name" id="type_name" class="form-control" placeholder="e.g. Presidential Suite" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Nightly Rate (₦)</label>
                    <input type="number" name="base_price" id="base_price" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Short Description</label>
                    <textarea name="description" id="description" class="form-control" rows="3"></textarea>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="submit" name="save_type" class="btn btn-primary w-100">Save Category Details</button>
            </div>
        </form>
    </div>
</div>

<script>
// Simple JavaScript to handle the "Edit" function within the modal
function editType(id, name, price, desc) {
    document.getElementById('type_id').value = id;
    document.getElementById('type_name').value = name;
    document.getElementById('base_price').value = price;
    document.getElementById('description').value = desc;
    document.getElementById('modalTitle').innerText = "Update Tier: " + name;
    
    var myModal = new bootstrap.Modal(document.getElementById('typeModal'));
    myModal.show();
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>