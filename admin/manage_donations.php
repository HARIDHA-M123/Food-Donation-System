<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Donations - Admin Panel</title>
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
                        <a class="nav-link" href="manage_users.php">Manage Users</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="manage_donations.php">Manage Donations</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="reports.php">Reports</a>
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

    <!-- Manage Donations Content -->
    <div class="container mt-4">
        <div class="row">
            <div class="col-lg-12">
                <h2 class="mb-4">Manage Donations</h2>
                
                <?php
                require_once '../includes/auth.php';
                
                if (!isAdminLoggedIn()) {
                    header("Location: login.php");
                    exit();
                }
                
                $conn = getConnection();
                
                // Get filter parameters
                $status = isset($_GET['status']) ? $_GET['status'] : 'all';
                $search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';
                
                // Build query based on filter
                $query = "SELECT d.*, u.name as donor_name, r.name as receiver_name FROM donations d 
                         LEFT JOIN users u ON d.donor_id = u.id 
                         LEFT JOIN users r ON d.receiver_id = r.id 
                         WHERE 1=1";
                $params = [];
                $types = "";
                
                if ($status !== 'all') {
                    $query .= " AND d.status = ?";
                    $params[] = $status;
                    $types .= "s";
                }
                
                if (!empty($search)) {
                    $query .= " AND (d.food_name LIKE ? OR d.description LIKE ? OR u.name LIKE ? OR r.name LIKE ?)";
                    $search_param = "%$search%";
                    $params[] = $search_param;
                    $params[] = $search_param;
                    $params[] = $search_param;
                    $params[] = $search_param;
                    $types .= "ssss";
                }
                
                $query .= " ORDER BY d.created_at DESC";
                
                $stmt = $conn->prepare($query);
                
                if (!empty($params)) {
                    $stmt->bind_param($types, ...$params);
                }
                
                $stmt->execute();
                $result = $stmt->get_result();
                ?>
                
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <form method="GET" class="d-flex">
                                <input type="text" class="form-control me-2" name="search" placeholder="Search donations..." value="<?php echo htmlspecialchars($search); ?>">
                                <select name="status" class="form-select me-2" onchange="this.form.submit()">
                                    <option value="all" <?php echo $status === 'all' ? 'selected' : ''; ?>>All Statuses</option>
                                    <option value="available" <?php echo $status === 'available' ? 'selected' : ''; ?>>Available</option>
                                    <option value="claimed" <?php echo $status === 'claimed' ? 'selected' : ''; ?>>Claimed</option>
                                    <option value="picked_up" <?php echo $status === 'picked_up' ? 'selected' : ''; ?>>Picked Up</option>
                                    <option value="delivered" <?php echo $status === 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                                    <option value="expired" <?php echo $status === 'expired' ? 'selected' : ''; ?>>Expired</option>
                                </select>
                                <button type="submit" class="btn btn-outline-success">Search</button>
                                <?php if ($search || $status !== 'all'): ?>
                                    <a href="manage_donations.php" class="btn btn-outline-secondary ms-2">Clear</a>
                                <?php endif; ?>
                            </form>
                        </div>
                    </div>
                </div>
                
                <?php
                if ($result->num_rows > 0) {
                    echo '<div class="table-responsive">';
                    echo '<table class="table table-striped">';
                    echo '<thead><tr><th>ID</th><th>Food Name</th><th>Donor</th><th>Receiver</th><th>Quantity</th><th>Status</th><th>Created</th><th>Actions</th></tr></thead>';
                    echo '<tbody>';
                    
                    while ($donation = $result->fetch_assoc()) {
                        echo '<tr>';
                        echo '<td>' . $donation['id'] . '</td>';
                        echo '<td>' . htmlspecialchars($donation['food_name']) . '</td>';
                        echo '<td>' . htmlspecialchars($donation['donor_name']) . '</td>';
                        echo '<td>' . ($donation['receiver_name'] ? htmlspecialchars($donation['receiver_name']) : 'Not claimed') . '</td>';
                        echo '<td>' . $donation['quantity'] . ' servings</td>';
                        echo '<td><span class="badge bg-' . getStatusClass($donation['status']) . '">' . ucfirst($donation['status']) . '</span></td>';
                        echo '<td>' . date('M d, Y', strtotime($donation['created_at'])) . '</td>';
                        echo '<td>';
                        echo '<a href="view_donation.php?id=' . $donation['id'] . '" class="btn btn-sm btn-info">View</a>';
                        echo '<a href="delete_donation.php?id=' . $donation['id'] . '" class="btn btn-sm btn-danger ms-1" onclick="return confirm(\'Are you sure you want to delete this donation?\')">Delete</a>';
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
                        case 'available': return 'success';
                        case 'claimed': return 'warning';
                        case 'picked_up': return 'primary';
                        case 'delivered': return 'success';
                        case 'expired': return 'secondary';
                        default: return 'secondary';
                    }
                }
                ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../js/main.js"></script>
</body>
</html>