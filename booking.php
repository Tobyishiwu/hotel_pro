<?php
include 'includes/db_config.php';

// Get the room type ID from the URL
$type_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch specific room type details
$stmt = $conn->prepare("SELECT * FROM room_types WHERE id = ?");
$stmt->bind_param("i", $type_id);
$stmt->execute();
$room = $stmt->get_result()->fetch_assoc();

if (!$room) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complete Your Reservation | Hotel Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Inter:wght@400;600&display=swap" rel="stylesheet">
    
    <style>
        body { background-color: #f4f7f6; font-family: 'Inter', sans-serif; }
        .booking-header { background: #121212; color: white; padding: 60px 0; margin-bottom: -50px; }
        .glass-form { background: white; border-radius: 20px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .summary-card { background: #fff; border-radius: 20px; border: 2px solid #eee; position: sticky; top: 20px; }
        .form-label { font-weight: 600; font-size: 0.85rem; color: #636e72; text-transform: uppercase; }
        .form-control { padding: 12px; border-radius: 10px; border: 1px solid #dfe6e9; }
        .form-control:focus { box-shadow: 0 0 0 3px rgba(197, 160, 89, 0.2); border-color: #c5a059; }
        .btn-reserve { background: #121212; color: white; border-radius: 10px; padding: 15px; font-weight: 600; transition: 0.3s; }
        .btn-reserve:hover { background: #c5a059; color: white; }
    </style>
</head>
<body>
<body>
    <?php include 'includes/navbar.php'; ?>
    ...
<div class="booking-header">
    <div class="container">
        <h1 class="display-5 fw-bold" style="font-family: 'Playfair Display';">Your Abuja Retreat Starts Here</h1>
        <p class="text-white-50">Please provide your details to secure the <?php echo $room['type_name']; ?>.</p>
    </div>
</div>

<div class="container pb-5">
    <form action="process_booking.php" method="POST" class="row">
        <input type="hidden" name="type_id" value="<?php echo $type_id; ?>">
        
        <div class="col-lg-7">
            <div class="card glass-form p-4 p-md-5">
                <h4 class="fw-bold mb-4">Guest Information</h4>
                
                <div class="row g-3 mb-4">
                    <div class="col-md-12">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="guest_name" class="form-control" placeholder="John Doe" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="guest_email" class="form-control" placeholder="john@example.com" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="guest_phone" class="form-control" placeholder="+234..." required>
                    </div>
                </div>

                <h4 class="fw-bold mb-4 pt-3 border-top">Stay Details</h4>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Check-In</label>
                        <input type="date" id="check_in" name="check_in" class="form-control" required min="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Check-Out</label>
                        <input type="date" id="check_out" name="check_out" class="form-control" required min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>">
                    </div>
                </div>
                
                <div class="mt-5">
                    <button type="submit" name="submit_booking" class="btn btn-reserve w-100 border-0 shadow-lg">Confirm Reservation</button>
                    <p class="text-center text-muted small mt-3">
                        <i class="bi bi-shield-lock"></i> Secured 256-bit Encrypted Transaction
                    </p>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card summary-card p-4">
                <img src="https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=800&q=80" class="rounded-3 mb-3 shadow-sm" alt="Room">
                <h5 class="fw-bold mb-1"><?php echo $room['type_name']; ?></h5>
                <p class="text-muted small border-bottom pb-3">Hotel Pro Abuja, Wuse 2</p>
                
                <div class="d-flex justify-content-between my-2">
                    <span class="text-muted">Rate per night:</span>
                    <span class="fw-bold">₦<?php echo number_format($room['base_price'], 0); ?></span>
                </div>

                <div class="bg-light p-3 rounded-3 my-3">
                    <div class="d-flex justify-content-between small mb-1">
                        <span>Check-in:</span>
                        <span id="sum-in" class="fw-semibold">--</span>
                    </div>
                    <div class="d-flex justify-content-between small">
                        <span>Check-out:</span>
                        <span id="sum-out" class="fw-semibold">--</span>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <h5 class="mb-0 fw-bold">Estimated Total</h5>
                    <h4 class="mb-0 fw-bold text-dark">₦<span id="total-price"><?php echo number_format($room['base_price'], 0); ?></span></h4>
                </div>
                
                <div class="mt-4">
                    <div class="d-flex align-items-center text-success small mb-2">
                        <i class="bi bi-check-circle-fill me-2"></i> Free High-Speed WiFi
                    </div>
                    <div class="d-flex align-items-center text-success small mb-2">
                        <i class="bi bi-check-circle-fill me-2"></i> Complimentary Breakfast
                    </div>
                    <div class="d-flex align-items-center text-success small">
                        <i class="bi bi-check-circle-fill me-2"></i> 24h Gym Access
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    // Live update of summary labels
    const checkInInput = document.getElementById('check_in');
    const checkOutInput = document.getElementById('check_out');
    const basePrice = <?php echo $room['base_price']; ?>;

    function updateSummary() {
        document.getElementById('sum-in').innerText = checkInInput.value || '--';
        document.getElementById('sum-out').innerText = checkOutInput.value || '--';
        
        if(checkInInput.value && checkOutInput.value) {
            let start = new Date(checkInInput.value);
            let end = new Date(checkOutInput.value);
            let diff = (end - start) / (1000 * 60 * 60 * 24);
            if(diff > 0) {
                let total = diff * basePrice;
                document.getElementById('total-price').innerText = total.toLocaleString();
            }
        }
    }

    checkInInput.addEventListener('change', updateSummary);
    checkOutInput.addEventListener('change', updateSummary);
</script>

</body>
</html>