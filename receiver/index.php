<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receiver Dashboard - Food Donation Platform</title>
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

    <!-- Dashboard Content -->
    <div class="container mt-4">
        <div class="row">
            <div class="col-lg-12">
                <h2 class="mb-4">Receiver Dashboard</h2>
                
                <?php
                require_once '../includes/auth.php';
                
                if (!isLoggedIn() || getUserType() !== 'receiver') {
                    header("Location: ../login.php");
                    exit();
                }
                
                $user = getCurrentUser();
                ?>
                
                <div class="alert alert-info">
                    Welcome, <strong><?php echo htmlspecialchars($user['name']); ?></strong>! You are logged in as a Receiver.
                    <?php if (!$user['verified']): ?>
                        <br><small class="text-warning">Your account is pending verification by admin.</small>
                    <?php endif; ?>
                </div>
                
                <div class="row g-4 mb-4">
                    <div class="col-md-4">
                        <div class="card text-center bg-success text-white">
                            <div class="card-body">
                                <i class="fas fa-utensils fa-3x mb-3"></i>
                                <h4><?php 
                                    $conn = getConnection();
                                    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM donations WHERE receiver_id = ?");
                                    $stmt->bind_param("i", $user['id']);
                                    $stmt->execute();
                                    $result = $stmt->get_result();
                                    $row = $result->fetch_assoc();
                                    echo $row['total'];
                                ?></h4>
                                <p>Donations Received</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-center bg-primary text-white">
                            <div class="card-body">
                                <i class="fas fa-check-circle fa-3x mb-3"></i>
                                <h4><?php 
                                    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM donations WHERE receiver_id = ? AND status = 'claimed'");
                                    $stmt->bind_param("i", $user['id']);
                                    $stmt->execute();
                                    $result = $stmt->get_result();
                                    $row = $result->fetch_assoc();
                                    echo $row['total'];
                                ?></h4>
                                <p>Claimed Donations</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-center bg-warning text-dark">
                            <div class="card-body">
                                <i class="fas fa-clock fa-3x mb-3"></i>
                                <h4><?php 
                                    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM donations WHERE receiver_id = ? AND status = 'picked_up'");
                                    $stmt->bind_param("i", $user['id']);
                                    $stmt->execute();
                                    $result = $stmt->get_result();
                                    $row = $result->fetch_assoc();
                                    echo $row['total'];
                                ?></h4>
                                <p>Donations Picked Up</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <h5>Recent Donations</h5>
                    </div>
                    <div class="card-body">
                        <?php
                        $stmt = $conn->prepare("SELECT d.*, u.name as donor_name FROM donations d JOIN users u ON d.donor_id = u.id WHERE d.receiver_id = ? ORDER BY d.updated_at DESC LIMIT 5");
                        $stmt->bind_param("i", $user['id']);
                        $stmt->execute();
                        $result = $stmt->get_result();
                        
                        if ($result->num_rows > 0) {
                            echo '<div class="table-responsive">';
                            echo '<table class="table table-striped">';
                            echo '<thead><tr><th>Food Name</th><th>Donor</th><th>Quantity</th><th>Claimed At</th><th>Status</th><th>Action</th></tr></thead>';
                            echo '<tbody>';
                            
                            while ($donation = $result->fetch_assoc()) {
                                echo '<tr>';
                                echo '<td>' . htmlspecialchars($donation['food_name']) . '</td>';
                                echo '<td>' . htmlspecialchars($donation['donor_name']) . '</td>';
                                echo '<td>' . $donation['quantity'] . ' servings</td>';
                                echo '<td>' . date('M d, Y H:i', strtotime($donation['updated_at'])) . '</td>';
                                echo '<td><span class="badge bg-' . getStatusClass($donation['status']) . '">' . ucfirst($donation['status']) . '</span></td>';
                                echo '<td><a href="view_donation.php?id=' . $donation['id'] . '" class="btn btn-sm btn-primary">View</a></td>';
                                echo '</tr>';
                            }
                            
                            echo '</tbody>';
                            echo '</table>';
                            echo '</div>';
                        } else {
                            echo '<p>No donations found. <a href="available_donations.php">Browse available donations</a>.</p>';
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
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../js/main.js"></script>
</body>
</html>