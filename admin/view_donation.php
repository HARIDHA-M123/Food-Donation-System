<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Donation - Admin Panel</title>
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

    <!-- View Donation Content -->
    <div class="container mt-4">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <h2 class="mb-4">Donation Details</h2>
                
                <?php
                require_once '../includes/auth.php';
                
                if (!isAdminLoggedIn()) {
                    header("Location: login.php");
                    exit();
                }
                
                $donation_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
                
                if ($donation_id <= 0) {
                    header("Location: manage_donations.php");
                    exit();
                }
                
                $conn = getConnection();
                
                // Get donation details
                $stmt = $conn->prepare("SELECT d.*, u.name as donor_name, u.email as donor_email, u.phone as donor_phone, r.name as receiver_name, r.email as receiver_email, r.phone as receiver_phone FROM donations d LEFT JOIN users u ON d.donor_id = u.id LEFT JOIN users r ON d.receiver_id = r.id WHERE d.id = ?");
                $stmt->bind_param("i", $donation_id);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result->num_rows !== 1) {
                    header("Location: manage_donations.php");
                    exit();
                }
                
                $donation = $result->fetch_assoc();
                ?>
                
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5>Donation Information</h5>
                            <span class="badge bg-<?php echo getStatusClass($donation['status']); ?>">
                                <?php echo ucfirst($donation['status']); ?>
                            </span>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Food Name:</strong> <?php echo htmlspecialchars($donation['food_name']); ?></p>
                                <p><strong>Food Type:</strong> <?php echo ucfirst(htmlspecialchars($donation['food_type'])); ?></p>
                                <p><strong>Quantity:</strong> <?php echo $donation['quantity']; ?> servings</p>
                                <p><strong>Description:</strong> <?php echo htmlspecialchars($donation['description']); ?></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Pickup Location:</strong> <?php echo htmlspecialchars($donation['pickup_location']); ?></p>
                                <p><strong>Pickup Time:</strong> <?php echo date('M d, Y H:i', strtotime($donation['pickup_time'])); ?></p>
                                <p><strong>Expiry Time:</strong> <?php echo date('M d, Y H:i', strtotime($donation['expiry_time'])); ?></p>
                                <p><strong>Created:</strong> <?php echo date('M d, Y H:i', strtotime($donation['created_at'])); ?></p>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <h5>Donor Information</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Name:</strong> <?php echo htmlspecialchars($donation['donor_name']); ?></p>
                                <p><strong>Email:</strong> <?php echo htmlspecialchars($donation['donor_email']); ?></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Phone:</strong> <?php echo htmlspecialchars($donation['donor_phone']); ?></p>
                            </div>
                        </div>
                        
                        <?php if ($donation['receiver_name']): ?>
                        <hr>
                        <h5>Receiver Information</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Name:</strong> <?php echo htmlspecialchars($donation['receiver_name']); ?></p>
                                <p><strong>Email:</strong> <?php echo htmlspecialchars($donation['receiver_email']); ?></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Phone:</strong> <?php echo htmlspecialchars($donation['receiver_phone']); ?></p>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <hr>
                        
                        <div class="d-flex justify-content-between">
                            <a href="manage_donations.php" class="btn btn-secondary">Back to Donations</a>
                            <a href="delete_donation.php?id=<?php echo $donation['id']; ?>" class="btn btn-danger" 
                               onclick="return confirm('Are you sure you want to delete this donation?')">Delete Donation</a>
                        </div>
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