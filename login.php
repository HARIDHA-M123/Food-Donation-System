<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Food Donation Platform</title>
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
                        <h3><i class="fas fa-sign-in-alt me-2"></i>Login to Food Donation Platform</h3>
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
                            $email = sanitizeInput($_POST['email']);
                            $password = $_POST['password'];
                            
                            $result = loginUser($email, $password);
                            
                            if ($result['status'] === 'success') {
                                // Redirect based on user type
                                switch ($result['user_type']) {
                                    case 'donor':
                                        header("Location: donor/index.php");
                                        break;
                                    case 'receiver':
                                        header("Location: receiver/index.php");
                                        break;
                                    default:
                                        header("Location: index.php");
                                }
                                exit();
                            } else {
                                echo '<div class="alert alert-danger">' . $result['message'] . '</div>';
                            }
                        }
                        ?>
                        
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="user_type" class="form-label">Login As</label>
                                <select class="form-select" id="user_type" name="user_type" onchange="updateForm(this.value)">
                                    <option value="donor" <?php echo $user_type === 'donor' ? 'selected' : ''; ?>>Donor</option>
                                    <option value="receiver" <?php echo $user_type === 'receiver' ? 'selected' : ''; ?>>Receiver (NGO)</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            
                            <button type="submit" class="btn btn-success w-100">Login</button>
                        </form>
                        
                        <div class="text-center mt-3">
                            <p>Don't have an account? <a href="register.php?user_type=<?php echo $user_type; ?>">Register here</a></p>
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
            window.location.href = 'login.php?user_type=' + userType;
        }
    </script>
</body>
</html>