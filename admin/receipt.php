<?php
session_start();
include '../includes/db_config.php';

if (!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit; }

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    // Fetch full booking details including room category and price
    $query = "SELECT b.*, r.room_number, rt.type_name, rt.base_price 
              FROM bookings b 
              JOIN rooms r ON b.room_id = r.id 
              JOIN room_types rt ON r.type_id = rt.id 
              WHERE b.id = $id";
    $result = $conn->query($query);
    $data = $result->fetch_assoc();

    if (!$data) { die("Receipt not found."); }

    // Calculate nights
    $checkin = new DateTime($data['check_in']);
    $checkout = new DateTime($data['check_out']);
    $nights = $checkin->diff($checkout)->days;
    if ($nights == 0) $nights = 1; // Minimum 1 night charge
    $total_amount = $nights * $data['base_price'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Receipt_<?php echo $data['booking_reference']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7f6; font-family: 'Inter', sans-serif; }
        .receipt-container { 
            background: white; max-width: 800px; margin: 30px auto; 
            padding: 50px; border-radius: 10px; box-shadow: 0 0 20px rgba(0,0,0,0.1); 
        }
        .invoice-logo { font-size: 28px; font-weight: 800; letter-spacing: -1px; color: #2d3436; }
        
        /* THE MAGIC: Hide everything except the receipt when printing */
        @media print {
            body { background: white; }
            .no-print, .btn { display: none !important; }
            .receipt-container { box-shadow: none; margin: 0; width: 100%; max-width: 100%; padding: 0; }
        }
    </style>
</head>
<body>

<div class="container no-print mt-4 text-center">
    <button onclick="window.print()" class="btn btn-dark">Print Receipt</button>
    <a href="bookings.php" class="btn btn-outline-secondary">Back to Bookings</a>
</div>

<div class="receipt-container">
    <div class="row mb-5">
        <div class="col-6">
            <div class="invoice-logo">HOTEL PRO</div>
            <p class="text-muted">Plot 1234, Justice Avenue,<br>Wuse 2, Abuja, Nigeria.</p>
        </div>
        <div class="col-6 text-end">
            <h2 class="text-uppercase text-muted">Receipt</h2>
            <p class="mb-0">Ref: <strong><?php echo $data['booking_reference']; ?></strong></p>
            <p>Date: <?php echo date('d M, Y'); ?></p>
        </div>
    </div>

    <hr>

    <div class="row my-5">
        <div class="col-6">
            <p class="text-muted mb-1">Guest Details</p>
            <h5 class="fw-bold"><?php echo $data['guest_name']; ?></h5>
            <p class="mb-0"><?php echo $data['guest_email']; ?></p>
            <p><?php echo $data['guest_phone']; ?></p>
        </div>
        <div class="col-6 text-end">
            <p class="text-muted mb-1">Stay Duration</p>
            <p class="mb-0">Check-in: <strong><?php echo $data['check_in']; ?></strong></p>
            <p>Check-out: <strong><?php echo $data['check_out']; ?></strong></p>
        </div>
    </div>

    <table class="table table-borderless my-4">
        <thead class="border-bottom">
            <tr>
                <th>Description</th>
                <th class="text-center">Nights</th>
                <th class="text-end">Rate</th>
                <th class="text-end">Total</th>
            </tr>
        </thead>
        <tbody>
            <tr class="border-bottom">
                <td>
                    <h6 class="mb-0">Room <?php echo $data['room_number']; ?> - <?php echo $data['type_name']; ?></h6>
                </td>
                <td class="text-center"><?php echo $nights; ?></td>
                <td class="text-end">₦<?php echo number_format($data['base_price'], 2); ?></td>
                <td class="text-end fw-bold">₦<?php echo number_format($total_amount, 2); ?></td>
            </tr>
        </tbody>
    </table>

    <div class="row justify-content-end">
        <div class="col-4 text-end">
            <div class="d-flex justify-content-between border-bottom py-2">
                <span>Subtotal:</span>
                <span>₦<?php echo number_format($total_amount, 2); ?></span>
            </div>
            <div class="d-flex justify-content-between py-2">
                <span class="fw-bold h5">Total:</span>
                <span class="fw-bold h5 text-primary">₦<?php echo number_format($total_amount, 2); ?></span>
            </div>
        </div>
    </div>

    <div class="mt-5 pt-5 text-center text-muted small">
        <p>Thank you for choosing Hotel Pro! Please come again.</p>
        <p class="fw-bold">Payment Status: <?php echo strtoupper($data['payment_status']); ?></p>
    </div>
</div>

</body>
</html>