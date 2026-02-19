<?php
include 'includes/db_config.php';


// Fetch available room types
$result = $conn->query("SELECT * FROM room_types");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Pro Abuja | Luxury & Comfort</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        :root { --gold: #c5a059; --dark: #121212; }
        body { font-family: 'Inter', sans-serif; background-color: #fff; color: #333; }
        h1, h2, .playfair { font-family: 'Playfair Display', serif; }

        /* Navbar */
        .navbar { background: rgba(0,0,0,0.9); backdrop-filter: blur(10px); }
        .nav-link { font-weight: 500; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px; }

        /* Hero Section */
        .hero {
            height: 90vh;
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), 
                        url('https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            display: flex; align-items: center; color: white;
        }

        /* Room Cards */
        .room-card { border: none; transition: transform 0.3s ease; overflow: hidden; }
        .room-card:hover { transform: translateY(-10px); }
        .room-img { height: 300px; object-fit: cover; }
        .btn-gold { background: var(--gold); color: white; border: none; padding: 12px 25px; }
        .btn-gold:hover { background: #af8d4a; color: white; }

        /* Feature Icons */
        .feature-icon { font-size: 2.5rem; color: var(--gold); margin-bottom: 1rem; }
    </style>
</head>
<body>
<body>
    <?php include 'includes/navbar.php'; ?>
 

<section class="hero">
    <div class="container">
        <div class="col-lg-7">
            <h1 class="display-2 mb-4">A Sanctuary in the Heart of <span style="color:var(--gold)">Abuja</span></h1>
            <p class="lead mb-5">Experience 5-star luxury at Hotel Pro. From the serene hills of Maitama to your bedside, we redefine comfort.</p>
            <a href="#rooms" class="btn btn-gold btn-lg">Explore Our Suites</a>
        </div>
    </div>
</section>

<section id="amenities" class="py-5 bg-light">
    <div class="container py-5 text-center">
        <h2 class="display-5 mb-5">World-Class Facilities</h2>
        <div class="row g-4">
            <div class="col-md-3">
                <i class="bi bi-wifi feature-icon"></i>
                <h5>Ultra-Fast Fiber</h5>
                <p class="small text-muted">Reliable 5G speeds for the business traveler.</p>
            </div>
            <div class="col-md-3">
                <i class="bi bi-cup-hot feature-icon"></i>
                <h5>Gourmet Dining</h5>
                <p class="small text-muted">Exquisite local and continental cuisine.</p>
            </div>
            <div class="col-md-3">
                <i class="bi bi-shield-check feature-icon"></i>
                <h5>Top-Tier Security</h5>
                <p class="small text-muted">24/7 surveillance and biometric access.</p>
            </div>
            <div class="col-md-3">
                <i class="bi bi-p-circle feature-icon"></i>
                <h5>Secure Parking</h5>
                <p class="small text-muted">Valet service in a gated compound.</p>
            </div>
        </div>
    </div>
</section>

<section id="rooms" class="py-5">
    <div class="container py-5">
        <div class="text-center mb-5">
            <h2 class="display-5">Exquisite Suites</h2>
            <p class="text-muted">Hand-crafted elegance for your stay.</p>
        </div>
        <div class="row g-4">
            <?php while($room = $result->fetch_assoc()): ?>
            <div class="col-md-4">
                <div class="card room-card shadow-sm">
                    <img src="https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=800&q=80" class="room-img" alt="Luxury Room">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h4 class="mb-0 fw-bold"><?php echo $room['type_name']; ?></h4>
                            <span class="text-primary fw-bold">₦<?php echo number_format($room['base_price'], 0); ?></span>
                        </div>
                        <p class="text-muted small mb-4"><?php echo $room['description']; ?></p>
                        <a href="booking.php?id=<?php echo $room['id']; ?>" class="btn btn-dark w-100 py-2">Reserve Now</a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<section id="location" class="py-5 bg-dark text-white">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h2 class="display-5 mb-4">Prime Location</h2>
                <p class="lead">Located in the tranquil district of Wuse 2, just 5 minutes from the Central Business District.</p>
                <p><i class="bi bi-geo-alt-fill text-warning me-2"></i> 12 Business Way, Off Adetokunbo Ademola, Abuja.</p>
                <p><i class="bi bi-telephone-fill text-warning me-2"></i> +234 800 HOTEL PRO</p>
            </div>
            <div class="col-md-6">
                <div class="rounded overflow-hidden" style="height: 300px; background: #333; display: flex; align-items: center; justify-content: center;">
                   <p class="text-muted">Interactive Map Placeholder</p>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="py-4 text-center border-top">
    <p class="mb-0 text-muted">&copy; 2026 Hotel Pro Abuja. Designed for Excellence.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>