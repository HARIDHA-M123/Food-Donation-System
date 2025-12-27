<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Admin Panel</title>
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
                        <a class="nav-link active" href="manage_users.php">Manage Users</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="manage_donations.php">Manage Donations</a>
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

    <!-- Manage Users Content -->
    <div class="container mt-4">
        <div class="row">
            <div class="col-lg-12">
                <h2 class="mb-4">Manage Users</h2>
                
                <?php
                require_once '../includes/auth.php';
                
                if (!isAdminLoggedIn()) {
                    header("Location: login.php");
                    exit();
                }
                
                $conn = getConnection();
                
                // Get filter parameter
                $filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
                $search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';
                
                // Build query based on filter
                $query = "SELECT * FROM users WHERE 1=1";
                $params = [];
                $types = "";
                
                if ($filter !== 'all') {
                    $query .= " AND user_type = ?";
                    $params[] = $filter;
                    $types .= "s";
                }
                
                if (!empty($search)) {
                    $query .= " AND (name LIKE ? OR email LIKE ? OR organization_name LIKE ?)";
                    $search_param = "%$search%";
                    $params[] = $search_param;
                    $params[] = $search_param;
                    $params[] = $search_param;
                    $types .= "sss";
                }
                
                $query .= " ORDER BY created_at DESC";
                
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
                                <input type="text" class="form-control me-2" name="search" placeholder="Search users..." value="<?php echo htmlspecialchars($search); ?>">
                                <select name="filter" class="form-select me-2" onchange="this.form.submit()">
                                    <option value="all" <?php echo $filter === 'all' ? 'selected' : ''; ?>>All Users</option>
                                    <option value="donor" <?php echo $filter === 'donor' ? 'selected' : ''; ?>>Donors</option>
                                    <option value="receiver" <?php echo $filter === 'receiver' ? 'selected' : ''; ?>>Receivers</option>
                                    <option value="admin" <?php echo $filter === 'admin' ? 'selected' : ''; ?>>Admins</option>
                                </select>
                                <button type="submit" class="btn btn-outline-success">Search</button>
                                <?php if ($search || $filter !== 'all'): ?>
                                    <a href="manage_users.php" class="btn btn-outline-secondary ms-2">Clear</a>
                                <?php endif; ?>
                            </form>
                        </div>
                    </div>
                </div>
                
                <?php
                if ($result->num_rows > 0) {
                    echo '<div class="table-responsive">';
                    echo '<table class="table table-striped">';
                    echo '<thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Type</th><th>Verified</th><th>Created</th><th>Actions</th></tr></thead>';
                    echo '<tbody>';
                    
                    while ($user = $result->fetch_assoc()) {
                        echo '<tr>';
                        echo '<td>' . $user['id'] . '</td>';
                        echo '<td>' . htmlspecialchars($user['name']) . '</td>';
                        echo '<td>' . htmlspecialchars($user['email']) . '</td>';
                        echo '<td><span class="badge bg-' . getUserTypeClass($user['user_type']) . '">' . ucfirst($user['user_type']) . '</span></td>';
                        echo '<td>';
                        if ($user['user_type'] === 'receiver') {
                            if ($user['verified']) {
                                echo '<span class="badge bg-success">Verified</span>';
                            } else {
                                echo '<span class="badge bg-warning">Pending</span>';
                            }
                        } else {
                            echo '<span class="badge bg-secondary">N/A</span>';
                        }
                        echo '</td>';
                        echo '<td>' . date('M d, Y', strtotime($user['created_at'])) . '</td>';
                        echo '<td>';
                        
                        if ($user['user_type'] === 'receiver') {
                            if ($user['verified']) {
                                echo '<a href="verify_user.php?id=' . $user['id'] . '&action=unverify" class="btn btn-sm btn-warning" onclick="return confirm(\'Are you sure you want to unverify this user?\')">Unverify</a>';
                            } else {
                                echo '<a href="verify_user.php?id=' . $user['id'] . '&action=verify" class="btn btn-sm btn-success" onclick="return confirm(\'Are you sure you want to verify this user?\')">Verify</a>';
                            }
                        }
                        
                        echo '<a href="view_user.php?id=' . $user['id'] . '" class="btn btn-sm btn-info ms-1">View</a>';
                        echo '<a href="delete_user.php?id=' . $user['id'] . '" class="btn btn-sm btn-danger ms-1" onclick="return confirm(\'Are you sure you want to delete this user?\')">Delete</a>';
                        echo '</td>';
                        echo '</tr>';
                    }
                    
                    echo '</tbody>';
                    echo '</table>';
                    echo '</div>';
                } else {
                    echo '<div class="alert alert-info">No users found.</div>';
                }
                
                function getUserTypeClass($user_type) {
                    switch($user_type) {
                        case 'donor': return 'success';
                        case 'receiver': return 'warning';
                        case 'admin': return 'danger';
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