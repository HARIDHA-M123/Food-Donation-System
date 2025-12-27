<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Food Donation Platform</title>
    <link rel="stylesheet" href="../css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card shadow">
                    <div class="card-header bg-success text-white text-center">
                        <h3><i class="fas fa-shield-alt me-2"></i>Admin Login</h3>
                    </div>
                    <div class="card-body">
                        <?php
                        require_once '../includes/auth.php';
                        
                        // Check if admin is already logged in
                        if (isAdminLoggedIn()) {
                            header("Location: index.php");
                            exit();
                        }
                        
                        if ($_SERVER["REQUEST_METHOD"] == "POST") {
                            $username = sanitizeInput($_POST['username']);
                            $password = $_POST['password'];
                            
                            $result = loginAdmin($username, $password);
                            
                            if ($result['status'] === 'success') {
                                header("Location: index.php");
                                exit();
                            } else {
                                echo '<div class="alert alert-danger">' . $result['message'] . '</div>';
                            }
                        }
                        ?>
                        
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" class="form-control" id="username" name="username" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            
                            <button type="submit" class="btn btn-success w-100">Login as Admin</button>
                        </form>
                        
                        <div class="text-center mt-3">
                            <a href="../index.php">Back to Home</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>