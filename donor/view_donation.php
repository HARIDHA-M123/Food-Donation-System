<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Donation - Food Donation Platform</title>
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
                        <a class="nav-link" href="add_donation.php">Add Donation</a>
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

    <!-- View Donation Content -->
    <div class="container mt-4">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <h2 class="mb-4">Donation Details</h2>
                
                <?php
                require_once '../includes/auth.php';
                
                if (!isLoggedIn() || getUserType() !== 'donor') {
                    header("Location: ../login.php");
                    exit();
                }
                
                $user = getCurrentUser();
                $donation_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
                
                if ($donation_id <= 0) {
                    header("Location: my_donations.php");
                    exit();
                }
                
                $conn = getConnection();
                
                // Get donation details
                $stmt = $conn->prepare("SELECT d.*, u.name as receiver_name FROM donations d LEFT JOIN users u ON d.receiver_id = u.id WHERE d.id = ? AND d.donor_id = ?");
                $stmt->bind_param("ii", $donation_id, $user['id']);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result->num_rows !== 1) {
                    header("Location: my_donations.php");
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
                                <?php if ($donation['receiver_name']): ?>
                                    <p><strong>Claimed By:</strong> <?php echo htmlspecialchars($donation['receiver_name']); ?></p>
                                <?php else: ?>
                                    <p><strong>Status:</strong> Not claimed yet</p>
                                <?php endif; ?>
                                <p><strong>Pickup Location:</strong> <?php echo htmlspecialchars($donation['pickup_location']); ?></p>
                                <p><strong>Pickup Time:</strong> <?php echo date('M d, Y H:i', strtotime($donation['pickup_time'])); ?></p>
                                <p><strong>Expiry Time:</strong> <?php echo date('M d, Y H:i', strtotime($donation['expiry_time'])); ?></p>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <div class="d-flex justify-content-between">
                            <?php if ($donation['status'] === 'available'): ?>
                                <a href="edit_donation.php?id=<?php echo $donation['id']; ?>" class="btn btn-warning">Edit</a>
                                <a href="delete_donation.php?id=<?php echo $donation['id']; ?>" class="btn btn-danger" 
                                   onclick="return confirm('Are you sure you want to delete this donation?')">Delete</a>
                            <?php endif; ?>
                            
                            <a href="my_donations.php" class="btn btn-secondary">Back to My Donations</a>
                        </div>
                    </div>
                </div>
                
                <?php if ($donation['receiver_name'] && in_array($donation['status'], ['claimed', 'picked_up', 'delivered'])): ?>
                <div class="card mt-4">
                    <div class="card-header">
                        <h5>Receiver Information</h5>
                    </div>
                    <div class="card-body">
                        <?php
                        $stmt = $conn->prepare("SELECT name, email, phone, address, organization_name FROM users WHERE id = ?");
                        $stmt->bind_param("i", $donation['receiver_id']);
                        $stmt->execute();
                        $receiver_result = $stmt->get_result();
                        $receiver = $receiver_result->fetch_assoc();
                        ?>
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Name:</strong> <?php echo htmlspecialchars($receiver['name']); ?></p>
                                <p><strong>Email:</strong> <?php echo htmlspecialchars($receiver['email']); ?></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Phone:</strong> <?php echo htmlspecialchars($receiver['phone']); ?></p>
                                <p><strong>Organization:</strong> <?php echo htmlspecialchars($receiver['organization_name']); ?></p>
                            </div>
                        </div>
                        <p><strong>Address:</strong> <?php echo htmlspecialchars($receiver['address']); ?></p>
                    </div>
                </div>
                <?php endif; ?>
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