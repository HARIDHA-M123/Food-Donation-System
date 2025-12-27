<?php
require_once 'db.php';

// User registration
function registerUser($name, $email, $password, $phone, $address, $user_type, $organization_name = null) {
    $conn = getConnection();
    
    // Check if email already exists
    $checkEmail = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $checkEmail->bind_param("s", $email);
    $checkEmail->execute();
    $result = $checkEmail->get_result();
    
    if ($result->num_rows > 0) {
        return ['status' => 'error', 'message' => 'Email already exists'];
    }
    
    // Hash the password
    $hashedPassword = hashPassword($password);
    
    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO users (name, email, password, phone, address, user_type, organization_name) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $name, $email, $hashedPassword, $phone, $address, $user_type, $organization_name);
    
    if ($stmt->execute()) {
        return ['status' => 'success', 'message' => 'Registration successful'];
    } else {
        return ['status' => 'error', 'message' => 'Registration failed: ' . $conn->error];
    }
    
    $stmt->close();
    $conn->close();
}

// User login
function loginUser($email, $password) {
    $conn = getConnection();
    
    // Prepare and bind
    $stmt = $conn->prepare("SELECT id, name, email, password, user_type, verified FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        
        if (verifyPassword($password, $user['password'])) {
            // Check if user is verified (for receiver organizations)
            if ($user['user_type'] === 'receiver' && !$user['verified']) {
                return ['status' => 'error', 'message' => 'Your account is not verified. Please contact admin.'];
            }
            
            // Start session and store user data
            session_start();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_type'] = $user['user_type'];
            
            return ['status' => 'success', 'message' => 'Login successful', 'user_type' => $user['user_type']];
        } else {
            return ['status' => 'error', 'message' => 'Invalid password'];
        }
    } else {
        return ['status' => 'error', 'message' => 'Invalid email'];
    }
    
    $stmt->close();
    $conn->close();
}

// Admin login
function loginAdmin($username, $password) {
    $conn = getConnection();
    
    // Prepare and bind
    $stmt = $conn->prepare("SELECT id, username, name, password FROM admin WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 1) {
        $admin = $result->fetch_assoc();
        
        if (verifyPassword($password, $admin['password'])) {
            // Start session and store admin data
            session_start();
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['admin_name'] = $admin['name'];
            $_SESSION['is_admin'] = true;
            
            return ['status' => 'success', 'message' => 'Admin login successful'];
        } else {
            return ['status' => 'error', 'message' => 'Invalid password'];
        }
    } else {
        return ['status' => 'error', 'message' => 'Invalid username'];
    }
    
    $stmt->close();
    $conn->close();
}

// Check if user is logged in
function isLoggedIn() {
    session_start();
    return isset($_SESSION['user_id']);
}

// Check if admin is logged in
function isAdminLoggedIn() {
    session_start();
    return isset($_SESSION['admin_id']);
}

// Get current user data
function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    $conn = getConnection();
    $user_id = $_SESSION['user_id'];
    
    $stmt = $conn->prepare("SELECT id, name, email, phone, address, user_type, organization_name FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 1) {
        return $result->fetch_assoc();
    }
    
    return null;
}

// Logout function
function logout() {
    session_start();
    session_destroy();
    return true;
}

// Logout admin
function logoutAdmin() {
    session_start();
    session_destroy();
    return true;
}