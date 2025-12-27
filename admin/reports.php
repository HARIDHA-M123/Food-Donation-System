<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Admin Panel</title>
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
                        <a class="nav-link" href="manage_donations.php">Manage Donations</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="reports.php">Reports</a>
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

    <!-- Reports Content -->
    <div class="container mt-4">
        <div class="row">
            <div class="col-lg-12">
                <h2 class="mb-4">Reports & Analytics</h2>
                
                <?php
                require_once '../includes/auth.php';
                
                if (!isAdminLoggedIn()) {
                    header("Location: login.php");
                    exit();
                }
                
                $conn = getConnection();
                ?>
                
                <div class="row g-4 mb-4">
                    <div class="col-md-3">
                        <div class="card text-center bg-success text-white">
                            <div class="card-body">
                                <i class="fas fa-users fa-3x mb-3"></i>
                                <h4><?php 
                                    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM users");
                                    $stmt->execute();
                                    $result = $stmt->get_result();
                                    $row = $result->fetch_assoc();
                                    echo $row['total'];
                                ?></h4>
                                <p>Total Users</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center bg-primary text-white">
                            <div class="card-body">
                                <i class="fas fa-utensils fa-3x mb-3"></i>
                                <h4><?php 
                                    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM donations");
                                    $stmt->execute();
                                    $result = $stmt->get_result();
                                    $row = $result->fetch_assoc();
                                    echo $row['total'];
                                ?></h4>
                                <p>Total Donations</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center bg-warning text-dark">
                            <div class="card-body">
                                <i class="fas fa-check-circle fa-3x mb-3"></i>
                                <h4><?php 
                                    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM donations WHERE status = 'delivered'");
                                    $stmt->execute();
                                    $result = $stmt->get_result();
                                    $row = $result->fetch_assoc();
                                    echo $row['total'];
                                ?></h4>
                                <p>Successful Donations</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-center bg-danger text-white">
                            <div class="card-body">
                                <i class="fas fa-exclamation-triangle fa-3x mb-3"></i>
                                <h4><?php 
                                    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM users WHERE user_type = 'receiver' AND verified = 0");
                                    $stmt->execute();
                                    $result = $stmt->get_result();
                                    $row = $result->fetch_assoc();
                                    echo $row['total'];
                                ?></h4>
                                <p>Pending Verifications</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-header">
                                <h5>Users by Type</h5>
                            </div>
                            <div class="card-body">
                                <?php
                                $stmt = $conn->prepare("SELECT user_type, COUNT(*) as count FROM users GROUP BY user_type");
                                $stmt->execute();
                                $result = $stmt->get_result();
                                
                                if ($result->num_rows > 0) {
                                    echo '<div class="table-responsive">';
                                    echo '<table class="table table-striped">';
                                    echo '<thead><tr><th>Type</th><th>Count</th></tr></thead>';
                                    echo '<tbody>';
                                    
                                    while ($row = $result->fetch_assoc()) {
                                        echo '<tr>';
                                        echo '<td>' . ucfirst($row['user_type']) . '</td>';
                                        echo '<td>' . $row['count'] . '</td>';
                                        echo '</tr>';
                                    }
                                    
                                    echo '</tbody>';
                                    echo '</table>';
                                    echo '</div>';
                                } else {
                                    echo '<p>No users found.</p>';
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-header">
                                <h5>Donations by Status</h5>
                            </div>
                            <div class="card-body">
                                <?php
                                $stmt = $conn->prepare("SELECT status, COUNT(*) as count FROM donations GROUP BY status");
                                $stmt->execute();
                                $result = $stmt->get_result();
                                
                                if ($result->num_rows > 0) {
                                    echo '<div class="table-responsive">';
                                    echo '<table class="table table-striped">';
                                    echo '<thead><tr><th>Status</th><th>Count</th></tr></thead>';
                                    echo '<tbody>';
                                    
                                    while ($row = $result->fetch_assoc()) {
                                        echo '<tr>';
                                        echo '<td><span class="badge bg-' . getStatusClass($row['status']) . '">' . ucfirst($row['status']) . '</span></td>';
                                        echo '<td>' . $row['count'] . '</td>';
                                        echo '</tr>';
                                    }
                                    
                                    echo '</tbody>';
                                    echo '</table>';
                                    echo '</div>';
                                } else {
                                    echo '<p>No donations found.</p>';
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <h5>Recent Activity</h5>
                    </div>
                    <div class="card-body">
                        <?php
                        $stmt = $conn->prepare("SELECT d.*, u.name as donor_name, r.name as receiver_name FROM donations d LEFT JOIN users u ON d.donor_id = u.id LEFT JOIN users r ON d.receiver_id = r.id ORDER BY d.updated_at DESC LIMIT 10");
                        $stmt->execute();
                        $result = $stmt->get_result();
                        
                        if ($result->num_rows > 0) {
                            echo '<div class="table-responsive">';
                            echo '<table class="table table-striped">';
                            echo '<thead><tr><th>Food</th><th>Donor</th><th>Receiver</th><th>Status</th><th>Updated</th></tr></thead>';
                            echo '<tbody>';
                            
                            while ($donation = $result->fetch_assoc()) {
                                echo '<tr>';
                                echo '<td>' . htmlspecialchars($donation['food_name']) . '</td>';
                                echo '<td>' . htmlspecialchars($donation['donor_name']) . '</td>';
                                echo '<td>' . ($donation['receiver_name'] ? htmlspecialchars($donation['receiver_name']) : 'Not claimed') . '</td>';
                                echo '<td><span class="badge bg-' . getStatusClass($donation['status']) . '">' . ucfirst($donation['status']) . '</span></td>';
                                echo '<td>' . date('M d, Y H:i', strtotime($donation['updated_at'])) . '</td>';
                                echo '</tr>';
                            }
                            
                            echo '</tbody>';
                            echo '</table>';
                            echo '</div>';
                        } else {
                            echo '<p>No recent activity found.</p>';
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../js/main.js"></script>
    <script>
        function getStatusClass(status) {
            switch(status) {
                case 'available': return 'success';
                case 'claimed': return 'warning';
                case 'picked_up': return 'primary';
                case 'delivered': return 'success';
                case 'expired': return 'secondary';
                default: return 'secondary';
            }
        }
    </script>
</body>
</html>