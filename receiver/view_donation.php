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

    <!-- View Donation Content -->
    <div class="container mt-4">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <h2 class="mb-4">Donation Details</h2>
                
                <?php
                require_once '../includes/auth.php';
                
                if (!isLoggedIn() || getUserType() !== 'receiver') {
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
                $stmt = $conn->prepare("SELECT d.*, u.name as donor_name, u.phone as donor_phone, u.address as donor_address FROM donations d JOIN users u ON d.donor_id = u.id WHERE d.id = ? AND d.receiver_id = ?");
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
                                <p><strong>Donor:</strong> <?php echo htmlspecialchars($donation['donor_name']); ?></p>
                                <p><strong>Donor Phone:</strong> <?php echo htmlspecialchars($donation['donor_phone']); ?></p>
                                <p><strong>Pickup Location:</strong> <?php echo htmlspecialchars($donation['pickup_location']); ?></p>
                                <p><strong>Pickup Time:</strong> <?php echo date('M d, Y H:i', strtotime($donation['pickup_time'])); ?></p>
                                <p><strong>Expiry Time:</strong> <?php echo date('M d, Y H:i', strtotime($donation['expiry_time'])); ?></p>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <div class="d-flex justify-content-between">
                            <?php if ($donation['status'] === 'claimed'): ?>
                                <a href="confirm_pickup.php?id=<?php echo $donation['id']; ?>" class="btn btn-success">Confirm Pickup</a>
                            <?php elseif ($donation['status'] === 'picked_up'): ?>
                                <span class="text-success">Donation Picked Up</span>
                            <?php endif; ?>
                            
                            <a href="my_donations.php" class="btn btn-secondary">Back to My Donations</a>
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
                case 'available': return 'secondary';
                case 'claimed': return 'warning';
                case 'picked_up': return 'primary';
                case 'delivered': return 'success';
                case 'expired': return 'danger';
                default: return 'secondary';
            }
        }
    </script>
</body>
</html>