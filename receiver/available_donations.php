<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Donations - Food Donation Platform</title>
    <link rel="stylesheet" href="../css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-success">
        <div class="container">
            <a class="navbar-brand" href="../index.php">
                <i class="fas fa-utensils me-2"></i>Food Donation Platform
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="available_donations.php">Available Donations</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="my_donations.php">My Donations</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            Account
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="profile.php">Profile</a></li>
                            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Available Donations Content -->
    <div class="container mt-4">
        <div class="row">
            <div class="col-lg-12">
                <h2 class="mb-4">Available Donations</h2>
                
                <?php
                require_once '../includes/auth.php';
                
                if (!isLoggedIn() || getUserType() !== 'receiver') {
                    header("Location: ../login.php");
                    exit();
                }
                
                $user = getCurrentUser();
                
                if (!$user['verified']) {
                    echo '<div class="alert alert-warning">Your account is pending verification by admin. You cannot claim donations until verified.</div>';
                }
                
                $conn = getConnection();
                
                // Get filter parameters
                $food_type = isset($_GET['food_type']) ? $_GET['food_type'] : 'all';
                $sort = isset($_GET['sort']) ? $_GET['sort'] : 'pickup_time';
                
                // Build query based on filters
                $query = "SELECT d.*, u.name as donor_name FROM donations d JOIN users u ON d.donor_id = u.id WHERE d.status = 'available'";
                
                if ($food_type !== 'all') {
                    $query .= " AND d.food_type = ?";
                    $stmt = $conn->prepare($query);
                    $stmt->bind_param("s", $food_type);
                } else {
                    $stmt = $conn->prepare($query);
                }
                
                $stmt->execute();
                $result = $stmt->get_result();
                ?>
                
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span><?php echo $result->num_rows; ?> available donations</span>
                        </div>
                        <div class="d-flex gap-2">
                            <div>
                                <label for="food_type" class="form-label me-2">Filter by Type:</label>
                                <select id="food_type" class="form-select d-inline-block w-auto" onchange="filterDonations()">
                                    <option value="all" <?php echo $food_type === 'all' ? 'selected' : ''; ?>>All Types</option>
                                    <option value="vegetarian" <?php echo $food_type === 'vegetarian' ? 'selected' : ''; ?>>Vegetarian</option>
                                    <option value="non-vegetarian" <?php echo $food_type === 'non-vegetarian' ? 'selected' : ''; ?>>Non-Vegetarian</option>
                                    <option value="vegan" <?php echo $food_type === 'vegan' ? 'selected' : ''; ?>>Vegan</option>
                                    <option value="other" <?php echo $food_type === 'other' ? 'selected' : ''; ?>>Other</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                
                <?php
                if ($result->num_rows > 0) {
                    echo '<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">';
                    
                    while ($donation = $result->fetch_assoc()) {
                        echo '<div class="col">';
                        echo '<div class="card h-100">';
                        echo '<div class="card-body">';
                        echo '<h5 class="card-title">' . htmlspecialchars($donation['food_name']) . '</h5>';
                        echo '<p class="card-text"><strong>Type:</strong> ' . ucfirst(htmlspecialchars($donation['food_type'])) . '</p>';
                        echo '<p class="card-text"><strong>Quantity:</strong> ' . $donation['quantity'] . ' servings</p>';
                        echo '<p class="card-text"><strong>Donor:</strong> ' . htmlspecialchars($donation['donor_name']) . '</p>';
                        echo '<p class="card-text"><strong>Pickup Location:</strong> ' . htmlspecialchars($donation['pickup_location']) . '</p>';
                        echo '<p class="card-text"><strong>Pickup Time:</strong> ' . date('M d, Y H:i', strtotime($donation['pickup_time'])) . '</p>';
                        echo '<p class="card-text"><strong>Expiry:</strong> ' . date('M d, Y H:i', strtotime($donation['expiry_time'])) . '</p>';
                        
                        if ($user['verified']) {
                            echo '<a href="claim_donation.php?id=' . $donation['id'] . '" class="btn btn-success w-100">Claim Donation</a>';
                        } else {
                            echo '<button class="btn btn-success w-100" disabled>Account Not Verified</button>';
                        }
                        
                        echo '</div>';
                        echo '</div>';
                        echo '</div>';
                    }
                    
                    echo '</div>';
                } else {
                    echo '<div class="alert alert-info">No available donations at the moment.</div>';
                }
                ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../js/main.js"></script>
    <script>
        function filterDonations() {
            const foodType = document.getElementById('food_type').value;
            window.location.href = 'available_donations.php?food_type=' + foodType;
        }
    </script>
</body>
</html>