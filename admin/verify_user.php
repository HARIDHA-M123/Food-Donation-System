<?php
require_once '../includes/auth.php';

if (!isAdminLoggedIn()) {
    header("Location: login.php");
    exit();
}

$user_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($user_id <= 0 || !in_array($action, ['verify', 'unverify'])) {
    header("Location: manage_users.php");
    exit();
}

$conn = getConnection();

// Get user details to verify it's a receiver
$stmt = $conn->prepare("SELECT user_type FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    header("Location: manage_users.php");
    exit();
}

$user = $result->fetch_assoc();

if ($user['user_type'] !== 'receiver') {
    header("Location: manage_users.php");
    exit();
}

// Update verification status
$verify = ($action === 'verify') ? 1 : 0;
$update_stmt = $conn->prepare("UPDATE users SET verified = ? WHERE id = ?");
$update_stmt->bind_param("ii", $verify, $user_id);

if ($update_stmt->execute()) {
    $message = $action === 'verify' ? 'User verified successfully' : 'User unverified successfully';
    header("Location: manage_users.php?message=" . urlencode($message));
} else {
    header("Location: manage_users.php?error=update_failed");
}

$stmt->close();
$update_stmt->close();
$conn->close();
?>