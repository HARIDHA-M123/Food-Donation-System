<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Food Donation Platform</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card shadow">
                    <div class="card-header bg-success text-white text-center">
                        <h3><i class="fas fa-user-plus me-2"></i>Create an Account</h3>
                    </div>
                    <div class="card-body">
                        <?php
                        require_once 'includes/auth.php';
                        
                        // Check if user is already logged in
                        if (isLoggedIn()) {
                            $user_type = getUserType();
                            switch ($user_type) {
                                case 'donor':
                                    header("Location: donor/index.php");
                                    break;
                                case 'receiver':
                                    header("Location: receiver/index.php");
                                    break;
                                case 'admin':
                                    header("Location: admin/index.php");
                                    break;
                                default:
                                    header("Location: index.php");
                            }
                            exit();
                        }
                        
                        $user_type = isset($_GET['user_type']) ? $_GET['user_type'] : 'donor';
                        
                        if ($_SERVER["REQUEST_METHOD"] == "POST") {
                            $name = sanitizeInput($_POST['name']);
                            $email = sanitizeInput($_POST['email']);
                            $password = $_POST['password'];
                            $confirm_password = $_POST['confirm_password'];
                            $phone = sanitizeInput($_POST['phone']);
                            $address = sanitizeInput($_POST['address']);
                            $organization_name = $user_type === 'receiver' ? sanitizeInput($_POST['organization_name']) : null;
                            
                            // Validation
                            if (empty($name) || empty($email) || empty($password) || empty($phone) || empty($address)) {
                                $error = "All fields are required";
                            } elseif ($password !== $confirm_password) {
                                $error = "Passwords do not match";
                            } elseif (strlen($password) < 6) {
                                $error = "Password must be at least 6 characters";
                            } else {
                                // Register user
                                $result = registerUser($name, $email, $password, $phone, $address, $user_type, $organization_name);
                                
                                if ($result['status'] === 'success') {
                                    echo '<div class="alert alert-success">' . $result['message'] . '</div>';
                                    echo '<div class="text-center"><a href="login.php?user_type=' . $user_type . '" class="btn btn-success">Login Now</a></div>';
                                } else {
                                    echo '<div class="alert alert-danger">' . $result['message'] . '</div>';
                                }
                            }
                            
                            if (isset($error)) {
                                echo '<div class="alert alert-danger">' . $error . '</div>';
                            }
                        }
                        ?>
                        
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="user_type" class="form-label">Register As</label>
                                <select class="form-select" id="user_type" name="user_type" onchange="updateForm(this.value)">
                                    <option value="donor" <?php echo $user_type === 'donor' ? 'selected' : ''; ?>>Donor (Individual/Business)</option>
                                    <option value="receiver" <?php echo $user_type === 'receiver' ? 'selected' : ''; ?>>Receiver (NGO/Orphanage/Shelter)</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="name" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="name" name="name" value="<?php echo isset($_POST['name']) ? $_POST['name'] : ''; ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="email" name="email" value="<?php echo isset($_POST['email']) ? $_POST['email'] : ''; ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" id="phone" name="phone" value="<?php echo isset($_POST['phone']) ? $_POST['phone'] : ''; ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="address" class="form-label">Address</label>
                                <textarea class="form-control" id="address" name="address" rows="3" required><?php echo isset($_POST['address']) ? $_POST['address'] : ''; ?></textarea>
                            </div>
                            
                            <?php if ($user_type === 'receiver'): ?>
                            <div class="mb-3">
                                <label for="organization_name" class="form-label">Organization Name</label>
                                <input type="text" class="form-control" id="organization_name" name="organization_name" value="<?php echo isset($_POST['organization_name']) ? $_POST['organization_name'] : ''; ?>" required>
                            </div>
                            <?php endif; ?>
                            
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="confirm_password" class="form-label">Confirm Password</label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                            </div>
                            
                            <button type="submit" class="btn btn-success w-100">Register</button>
                        </form>
                        
                        <div class="text-center mt-3">
                            <p>Already have an account? <a href="login.php?user_type=<?php echo $user_type; ?>">Login here</a></p>
                            <a href="index.php">Back to Home</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function updateForm(userType) {
            window.location.href = 'register.php?user_type=' + userType;
        }
    </script>
</body>
</html>