<nav class="navbar navbar-expand-lg fixed-top shadow-sm" id="mainNav">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            <span style="color: #c5a059;">HOTEL</span>PRO
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navContent">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navContent">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link px-3" href="index.php#rooms">Suites</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="index.php#amenities">Facilities</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="index.php#location">Location</a></li>
                
                <?php if(isset($_SESSION['admin_id'])): ?>
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-dark btn-sm px-4 rounded-pill" href="admin/dashboard.php">
                            <i class="bi bi-speedometer2 me-1"></i> Dashboard
                        </a>
                    </li>
                <?php else: ?>
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-outline-dark btn-sm px-4 rounded-pill" href="admin/login.php">
                            Staff Login
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<style>
    .navbar {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        transition: all 0.3s ease;
        padding: 15px 0;
    }
    .navbar-brand { font-size: 1.5rem; letter-spacing: -1px; }
    .nav-link { 
        font-weight: 600; 
        color: #2d3436 !important; 
        font-size: 0.9rem;
        transition: color 0.3s;
    }
    .nav-link:hover { color: #c5a059 !important; }
    
    /* Offset for fixed navbar so content doesn't hide behind it */
    body { padding-top: 80px; }
</style>