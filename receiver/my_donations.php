<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Donations - Food Donation Platform</title>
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

    <!-- My Donations Content -->
    <div class="container mt-4">
        <div class="row">
            <div class="col-lg-12">
                <h2 class="mb-4">My Donations</h2>
                
                <?php
                require_once '../includes/auth.php';
                
                if (!isLoggedIn() || getUserType() !== 'receiver') {
                    header("Location: ../login.php");
                    exit();
                }
                
                $user = getCurrentUser();
                $conn = getConnection();
                
                // Get filter parameter
                $filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
                
                // Build query based on filter
                $query = "SELECT d.*, u.name as donor_name, u.phone as donor_phone FROM donations d JOIN users u ON d.donor_id = u.id WHERE d.receiver_id = ?";
                
                if ($filter !== 'all') {
                    $query .= " AND d.status = ?";
                    $stmt = $conn->prepare($query);
                    $stmt->bind_param("is", $user['id'], $filter);
                } else {
                    $stmt = $conn->prepare($query);
                    $stmt->bind_param("i", $user['id']);
                }
                
                $stmt->execute();
                $result = $stmt->get_result();
                ?>
                
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span>Showing <?php echo $result->num_rows; ?> donations</span>
                        </div>
                        <div>
                            <label for="filter" class="form-label me-2">Filter:</label>
                            <select id="filter" class="form-select d-inline-block w-auto" onchange="filterDonations(this.value)">
                                <option value="all" <?php echo $filter === 'all' ? 'selected' : ''; ?>>All Donations</option>
                                <option value="claimed" <?php echo $filter === 'claimed' ? 'selected' : ''; ?>>Claimed</option>
                                <option value="picked_up" <?php echo $filter === 'picked_up' ? 'selected' : ''; ?>>Picked Up</option>
                                <option value="delivered" <?php echo $filter === 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <?php
                if ($result->num_rows > 0) {
                    echo '<div class="table-responsive">';
                    echo '<table class="table table-striped">';
                    echo '<thead><tr><th>Food Name</th><th>Type</th><th>Quantity</th><th>Donor</th><th>Pickup Time</th><th>Status</th><th>Actions</th></tr></thead>';
                    echo '<tbody>';
                    
                    while ($donation = $result->fetch_assoc()) {
                        echo '<tr>';
                        echo '<td>' . htmlspecialchars($donation['food_name']) . '</td>';
                        echo '<td>' . ucfirst(htmlspecialchars($donation['food_type'])) . '</td>';
                        echo '<td>' . $donation['quantity'] . ' servings</td>';
                        echo '<td>' . htmlspecialchars($donation['donor_name']) . '<br><small>' . htmlspecialchars($donation['donor_phone']) . '</small></td>';
                        echo '<td>' . date('M d, Y H:i', strtotime($donation['pickup_time'])) . '</td>';
                        echo '<td><span class="badge bg-' . getStatusClass($donation['status']) . '">' . ucfirst($donation['status']) . '</span></td>';
                        
                        echo '<td>';
                        if ($donation['status'] === 'claimed') {
                            echo '<a href="confirm_pickup.php?id=' . $donation['id'] . '" class="btn btn-sm btn-primary">Confirm Pickup</a>';
                        } elseif ($donation['status'] === 'picked_up') {
                            echo '<span class="text-success">Picked Up</span>';
                        } elseif ($donation['status'] === 'delivered') {
                            echo '<span class="text-success">Delivered</span>';
                        }
                        echo '<a href="view_donation.php?id=' . $donation['id'] . '" class="btn btn-sm btn-info ms-1">View</a>';
                        echo '</td>';
                        
                        echo '</tr>';
                    }
                    
                    echo '</tbody>';
                    echo '</table>';
                    echo '</div>';
                } else {
                    echo '<div class="alert alert-info">No donations found.</div>';
                }
                
                function getStatusClass($status) {
                    switch($status) {
                        case 'available': return 'secondary';
                        case 'claimed': return 'warning';
                        case 'picked_up': return 'primary';
                        case 'delivered': return 'success';
                        case 'expired': return 'danger';
                        default: return 'secondary';
                    }
                }
                ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../js/main.js"></script>
    <script>
        function filterDonations(filter) {
            window.location.href = 'my_donations.php?filter=' + filter;
        }
    </script>
</body>
</html>