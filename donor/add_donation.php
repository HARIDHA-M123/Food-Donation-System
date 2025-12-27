<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Donation - Food Donation Platform</title>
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

    <!-- Add Donation Content -->
    <div class="container mt-4">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <h2 class="mb-4">Add New Food Donation</h2>
                
                <?php
                require_once '../includes/auth.php';
                
                if (!isLoggedIn() || getUserType() !== 'donor') {
                    header("Location: ../login.php");
                    exit();
                }
                
                $user = getCurrentUser();
                
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $food_name = sanitizeInput($_POST['food_name']);
                    $food_type = sanitizeInput($_POST['food_type']);
                    $quantity = (int)$_POST['quantity'];
                    $description = sanitizeInput($_POST['description']);
                    $pickup_location = sanitizeInput($_POST['pickup_location']);
                    $pickup_date = sanitizeInput($_POST['pickup_date']);
                    $pickup_time = sanitizeInput($_POST['pickup_time']);
                    $expiry_date = sanitizeInput($_POST['expiry_date']);
                    $expiry_time = sanitizeInput($_POST['expiry_time']);
                    
                    // Combine date and time
                    $pickup_datetime = $pickup_date . ' ' . $pickup_time;
                    $expiry_datetime = $expiry_date . ' ' . $expiry_time;
                    
                    // Validation
                    if (empty($food_name) || empty($quantity) || empty($pickup_location) || empty($pickup_date) || empty($pickup_time) || empty($expiry_date) || empty($expiry_time)) {
                        $error = "All fields are required";
                    } elseif ($quantity <= 0) {
                        $error = "Quantity must be greater than 0";
                    } elseif (strtotime($pickup_datetime) < time()) {
                        $error = "Pickup time cannot be in the past";
                    } elseif (strtotime($expiry_datetime) < strtotime($pickup_datetime)) {
                        $error = "Expiry time must be after pickup time";
                    } else {
                        // Insert donation into database
                        $conn = getConnection();
                        
                        $stmt = $conn->prepare("INSERT INTO donations (donor_id, food_name, food_type, quantity, description, pickup_location, pickup_time, expiry_time) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                        $stmt->bind_param("isssssss", $user['id'], $food_name, $food_type, $quantity, $description, $pickup_location, $pickup_datetime, $expiry_datetime);
                        
                        if ($stmt->execute()) {
                            echo '<div class="alert alert-success">Donation added successfully!</div>';
                            echo '<a href="my_donations.php" class="btn btn-success">View My Donations</a>';
                        } else {
                            $error = "Error adding donation: " . $conn->error;
                        }
                        
                        $stmt->close();
                        $conn->close();
                    }
                    
                    if (isset($error)) {
                        echo '<div class="alert alert-danger">' . $error . '</div>';
                    }
                }
                ?>
                
                <div class="card">
                    <div class="card-body">
                        <form method="POST" action="">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="food_name" class="form-label">Food Name *</label>
                                    <input type="text" class="form-control" id="food_name" name="food_name" value="<?php echo isset($_POST['food_name']) ? htmlspecialchars($_POST['food_name']) : ''; ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="food_type" class="form-label">Food Type *</label>
                                    <select class="form-select" id="food_type" name="food_type" required>
                                        <option value="">Select Food Type</option>
                                        <option value="vegetarian" <?php echo (isset($_POST['food_type']) && $_POST['food_type'] === 'vegetarian') ? 'selected' : ''; ?>>Vegetarian</option>
                                        <option value="non-vegetarian" <?php echo (isset($_POST['food_type']) && $_POST['food_type'] === 'non-vegetarian') ? 'selected' : ''; ?>>Non-Vegetarian</option>
                                        <option value="vegan" <?php echo (isset($_POST['food_type']) && $_POST['food_type'] === 'vegan') ? 'selected' : ''; ?>>Vegan</option>
                                        <option value="other" <?php echo (isset($_POST['food_type']) && $_POST['food_type'] === 'other') ? 'selected' : ''; ?>>Other</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="quantity" class="form-label">Quantity (Number of Servings) *</label>
                                <input type="number" class="form-control" id="quantity" name="quantity" min="1" value="<?php echo isset($_POST['quantity']) ? htmlspecialchars($_POST['quantity']) : ''; ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="3"><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
                                <div class="form-text">Include any special instructions or details about the food</div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="pickup_location" class="form-label">Pickup Location *</label>
                                <input type="text" class="form-control" id="pickup_location" name="pickup_location" value="<?php echo isset($_POST['pickup_location']) ? htmlspecialchars($_POST['pickup_location']) : ''; ?>" required>
                                <div class="form-text">Where the food can be picked up</div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="pickup_date" class="form-label">Pickup Date *</label>
                                    <input type="date" class="form-control" id="pickup_date" name="pickup_date" min="<?php echo date('Y-m-d'); ?>" value="<?php echo isset($_POST['pickup_date']) ? htmlspecialchars($_POST['pickup_date']) : ''; ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="pickup_time" class="form-label">Pickup Time *</label>
                                    <input type="time" class="form-control" id="pickup_time" name="pickup_time" value="<?php echo isset($_POST['pickup_time']) ? htmlspecialchars($_POST['pickup_time']) : ''; ?>" required>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="expiry_date" class="form-label">Expiry Date *</label>
                                    <input type="date" class="form-control" id="expiry_date" name="expiry_date" min="<?php echo date('Y-m-d'); ?>" value="<?php echo isset($_POST['expiry_date']) ? htmlspecialchars($_POST['expiry_date']) : ''; ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="expiry_time" class="form-label">Expiry Time *</label>
                                    <input type="time" class="form-control" id="expiry_time" name="expiry_time" value="<?php echo isset($_POST['expiry_time']) ? htmlspecialchars($_POST['expiry_time']) : ''; ?>" required>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-success">Add Donation</button>
                            <a href="index.php" class="btn btn-secondary">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../js/main.js"></script>
</body>
</html>