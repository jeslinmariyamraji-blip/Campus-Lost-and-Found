<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Check if logged in and is admin or item owner
if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}

// Get parameters
$claim_id = isset($_GET['claim_id']) ? (int)$_GET['claim_id'] : 0;
$action = isset($_GET['action']) ? $_GET['action'] : '';
$item_id = isset($_GET['item_id']) ? (int)$_GET['item_id'] : 0;

if (!$claim_id || !$action || !$item_id) {
    header('Location: items.php');
    exit();
}

// Get claim details
$sql = "SELECT c.*, i.user_id as owner_id, i.title as item_title, u.email as claimant_email, u.name as claimant_name
        FROM claims c
        JOIN items i ON c.item_id = i.id
        JOIN users u ON c.claimant_id = u.id
        WHERE c.id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $claim_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$claim = mysqli_fetch_assoc($result);

if (!$claim) {
    header('Location: items.php');
    exit();
}

// Check permission
if (!isAdmin() && $_SESSION['user_id'] != $claim['owner_id']) {
    header('Location: items.php');
    exit();
}

// Process action
if ($action === 'approve') {
    // Update claim status
    if (updateClaimStatus($claim_id, 'approved')) {
        // Update item status
        updateItemStatus($item_id, 'claimed');

        // Send notification to claimant
        $message = "Your claim for '" . $claim['item_title'] . "' has been APPROVED! Please contact the owner to collect your item.";
        createNotification($claim['claimant_id'], $message, 'claim_approved');

        // Send notification to owner
        $message = "You have APPROVED the claim for '" . $claim['item_title'] . "' by " . $claim['claimant_name'] . ".";
        createNotification($claim['owner_id'], $message, 'claim_approved');

        $_SESSION['success'] = "Claim approved successfully!";
    } else {
        $_SESSION['error'] = "Failed to approve claim.";
    }
} elseif ($action === 'reject') {
    // Update claim status
    if (updateClaimStatus($claim_id, 'rejected')) {
        // Send notification to claimant
        $message = "Your claim for '" . $claim['item_title'] . "' has been REJECTED.";
        createNotification($claim['claimant_id'], $message, 'claim_rejected');

        $_SESSION['success'] = "Claim rejected successfully!";
    } else {
        $_SESSION['error'] = "Failed to reject claim.";
    }
} elseif ($action === 'resolve') {
    // Mark item as resolved
    if (updateItemStatus($item_id, 'resolved')) {
        // Update all claims as rejected
        $sql = "UPDATE claims SET status = 'rejected' WHERE item_id = ? AND status = 'pending'";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $item_id);
        mysqli_stmt_execute($stmt);

        $_SESSION['success'] = "Item marked as resolved!";
    } else {
        $_SESSION['error'] = "Failed to resolve item.";
    }
}

// Redirect back to item detail
header('Location: item-detail.php?id=' . $item_id);
exit();
?>
