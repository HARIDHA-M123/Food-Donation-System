<?php
require_once '../includes/auth.php';

if (!isAdminLoggedIn()) {
    header("Location: login.php");
    exit();
}

$user_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($user_id <= 0) {
    header("Location: manage_users.php");
    exit();
}

$conn = getConnection();

// Check if user exists
$stmt = $conn->prepare("SELECT id, user_type FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    header("Location: manage_users.php");
    exit();
}

$user = $result->fetch_assoc();

// Prevent admin from deleting themselves
if ($user_id == $_SESSION['admin_id'] && $user['user_type'] === 'admin') {
    header("Location: manage_users.php?error=cannot_delete_self");
    exit();
}

// Delete the user (this will also delete their donations due to foreign key constraints)
$delete_stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
$delete_stmt->bind_param("i", $user_id);

if ($delete_stmt->execute()) {
    header("Location: manage_users.php?message=User deleted successfully");
} else {
    header("Location: manage_users.php?error=delete_failed");
}

$stmt->close();
$delete_stmt->close();
$conn->close();
?>