<?php
require_once '../includes/auth.php';

if (!isLoggedIn() || getUserType() !== 'receiver') {
    header("Location: ../login.php");
    exit();
}

$user = getCurrentUser();

if (!$user['verified']) {
    header("Location: available_donations.php");
    exit();
}

$donation_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($donation_id <= 0) {
    header("Location: available_donations.php");
    exit();
}

$conn = getConnection();

// Get donation details
$stmt = $conn->prepare("SELECT d.*, u.name as donor_name, u.phone as donor_phone, u.address as donor_address FROM donations d JOIN users u ON d.donor_id = u.id WHERE d.id = ? AND d.status = 'available'");
$stmt->bind_param("i", $donation_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    header("Location: available_donations.php");
    exit();
}

$donation = $result->fetch_assoc();

// Process claim
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $conn->prepare("UPDATE donations SET receiver_id = ?, status = 'claimed', updated_at = NOW() WHERE id = ? AND status = 'available'");
    $stmt->bind_param("ii", $user['id'], $donation_id);
    
    if ($stmt->execute() && $stmt->affected_rows > 0) {
        // Send notification to donor (in a real app, you would send an email/SMS)
        // For now, just redirect with success message
        header("Location: my_donations.php?claimed=success");
        exit();
    } else {
        $error = "Failed to claim donation. It might have been claimed by someone else.";
    }
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Claim Donation - Food Donation Platform</title>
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

    <!-- Claim Donation Content -->
    <div class="container mt-4">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <h2 class="mb-4">Claim Donation</h2>
                
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <div class="card">
                    <div class="card-header">
                        <h5>Donation Details</h5>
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
                        
                        <div class="alert alert-warning">
                            <p><i class="fas fa-exclamation-triangle me-2"></i>By claiming this donation, you agree to:</p>
                            <ul>
                                <li>Arrive at the pickup location on time</li>
                                <li>Collect the food within the specified time frame</li>
                                <li>Properly store and distribute the food</li>
                            </ul>
                        </div>
                        
                        <form method="POST" action="">
                            <button type="submit" class="btn btn-success btn-lg w-100">Claim This Donation</button>
                        </form>
                        
                        <div class="mt-3">
                            <a href="available_donations.php" class="btn btn-secondary">Back to Available Donations</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../js/main.js"></script>
</body>
</html>