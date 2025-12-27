<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Donation Platform</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-success">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-utensils me-2"></i>Food Donation Platform
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#services">Services</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            Login
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="login.php?user_type=donor"><i class="fas fa-user"></i> Donor Login</a></li>
                            <li><a class="dropdown-item" href="login.php?user_type=receiver"><i class="fas fa-home"></i> Receiver Login</a></li>
                            <li><a class="dropdown-item" href="admin/login.php"><i class="fas fa-shield-alt"></i> Admin Login</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            Register
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="register.php?user_type=donor"><i class="fas fa-user-plus"></i> Donor Register</a></li>
                            <li><a class="dropdown-item" href="register.php?user_type=receiver"><i class="fas fa-home"></i> Receiver Register</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero bg-success text-white py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-4">Connect Food Donors with Those in Need</h1>
                    <p class="lead mb-4">Reduce food waste and help feed hungry people in your community through our simple platform.</p>
                    <div class="d-flex gap-3">
                        <a href="register.php?user_type=donor" class="btn btn-light btn-lg">Donate Food</a>
                        <a href="register.php?user_type=receiver" class="btn btn-outline-light btn-lg">Receive Food</a>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <img src="images/hero-food.png" alt="Food Donation" class="img-fluid rounded" style="max-height: 300px;">
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center mb-5">
                    <h2 class="fw-bold">About Our Mission</h2>
                    <p class="lead text-muted">Connecting food donors with receivers to reduce waste and fight hunger</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-4 text-center">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <i class="fas fa-apple-alt fa-3x text-success mb-3"></i>
                            <h4>Reduce Food Waste</h4>
                            <p>Prevent perfectly good food from going to waste by connecting it with those who need it.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 text-center">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <i class="fas fa-hands-helping fa-3x text-success mb-3"></i>
                            <h4>Help Communities</h4>
                            <p>Support NGOs, orphanages, and shelters in feeding those who are hungry.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 text-center">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <i class="fas fa-globe-americas fa-3x text-success mb-3"></i>
                            <h4>Build Connections</h4>
                            <p>Create a network of compassion between donors and receivers in your area.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center mb-5">
                    <h2 class="fw-bold">How It Works</h2>
                    <p class="lead text-muted">Simple steps to connect donors with receivers</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="fas fa-utensils fa-2x"></i>
                            </div>
                            <h4>Donors Post Food</h4>
                            <p>Restaurants, households, and organizations can post available food donations with details about type, quantity, and pickup location.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="fas fa-search fa-2x"></i>
                            </div>
                            <h4>Receivers Find Food</h4>
                            <p>NGOs, orphanages, and shelters can browse available donations in their area and claim what they need.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="fas fa-truck fa-2x"></i>
                            </div>
                            <h4>Pickup & Delivery</h4>
                            <p>Volunteers can help with pickup and delivery, or donors and receivers coordinate directly.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-5 bg-success text-white">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-3 mb-4 mb-md-0">
                    <h2 class="display-4 fw-bold">1000+</h2>
                    <p class="lead">Foods Donated</p>
                </div>
                <div class="col-md-3 mb-4 mb-md-0">
                    <h2 class="display-4 fw-bold">500+</h2>
                    <p class="lead">People Fed</p>
                </div>
                <div class="col-md-3 mb-4 mb-md-0">
                    <h2 class="display-4 fw-bold">50+</h2>
                    <p class="lead">Organizations</p>
                </div>
                <div class="col-md-3 mb-4 mb-md-0">
                    <h2 class="display-4 fw-bold">25+</h2>
                    <p class="lead">Volunteers</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <h5><i class="fas fa-utensils me-2"></i>Food Donation Platform</h5>
                    <p>Connecting food donors with receivers to reduce waste and fight hunger in our communities.</p>
                </div>
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <h5>Contact Us</h5>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-envelope me-2"></i> info@fooddonation.org</li>
                        <li><i class="fas fa-phone me-2"></i> +1 (555) 123-4567</li>
                        <li><i class="fas fa-map-marker-alt me-2"></i> 123 Charity Street, City</li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="register.php?user_type=donor" class="text-white text-decoration-none">Donate Food</a></li>
                        <li><a href="register.php?user_type=receiver" class="text-white text-decoration-none">Receive Food</a></li>
                        <li><a href="login.php" class="text-white text-decoration-none">Login</a></li>
                        <li><a href="about.php" class="text-white text-decoration-none">About Us</a></li>
                    </ul>
                </div>
            </div>
            <hr class="my-4">
            <div class="text-center">
                <p>&copy; 2025 Food Donation Platform. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>