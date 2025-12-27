<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'food_donation');

// Create connection
function getConnection() {
    try {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        
        // Check connection
        if ($conn->connect_error) {
            throw new Exception("Connection failed: " . $conn->connect_error);
        }
        
        return $conn;
    } catch (Exception $e) {
        die("Connection error: " . $e->getMessage());
    }
}

// Function to sanitize input data
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Function to hash password
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

// Function to verify password
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

// Function to check if user is logged in
function isLoggedIn() {
    session_start();
    return isset($_SESSION['user_id']);
}

// Function to get current user type
function getUserType() {
    session_start();
    return isset($_SESSION['user_type']) ? $_SESSION['user_type'] : null;
}

// Function to redirect based on user type
function redirectBasedOnLogin() {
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
}