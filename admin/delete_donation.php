<?php
require_once '../includes/auth.php';

if (!isAdminLoggedIn()) {
    header("Location: login.php");
    exit();
}

$donation_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($donation_id <= 0) {
    header("Location: manage_donations.php");
    exit();
}

$conn = getConnection();

// Delete the donation
$delete_stmt = $conn->prepare("DELETE FROM donations WHERE id = ?");
$delete_stmt->bind_param("i", $donation_id);

if ($delete_stmt->execute()) {
    header("Location: manage_donations.php?message=Donation deleted successfully");
} else {
    header("Location: manage_donations.php?error=delete_failed");
}

$delete_stmt->close();
$conn->close();
?>