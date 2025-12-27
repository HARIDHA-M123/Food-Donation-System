<?php
require_once '../includes/auth.php';

if (!isLoggedIn() || getUserType() !== 'donor') {
    header("Location: ../login.php");
    exit();
}

$user = getCurrentUser();
$donation_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($donation_id <= 0) {
    header("Location: my_donations.php");
    exit();
}

$conn = getConnection();

// Get donation details to verify ownership and status
$stmt = $conn->prepare("SELECT status FROM donations WHERE id = ? AND donor_id = ?");
$stmt->bind_param("ii", $donation_id, $user['id']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    header("Location: my_donations.php");
    exit();
}

$donation = $result->fetch_assoc();

// Only allow deletion if donation is still available (not claimed)
if ($donation['status'] !== 'available') {
    header("Location: my_donations.php?error=not_available");
    exit();
}

// Delete the donation
$delete_stmt = $conn->prepare("DELETE FROM donations WHERE id = ? AND donor_id = ?");
$delete_stmt->bind_param("ii", $donation_id, $user['id']);

if ($delete_stmt->execute() && $delete_stmt->affected_rows > 0) {
    header("Location: my_donations.php?deleted=success");
    exit();
} else {
    header("Location: my_donations.php?error=delete_failed");
    exit();
}

$stmt->close();
$delete_stmt->close();
$conn->close();
?>