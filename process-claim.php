<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Check if logged in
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
    if (updateClaimStatus($claim_id, 'approved')) {
        updateItemStatus($item_id, 'claimed');

        // Send notification to claimant
        $message = "Your claim for '" . $claim['item_title'] . "' has been APPROVED! Please contact the owner to collect your item.";
        createNotification($claim['claimant_id'], $message, 'claim_approved');

        header('Location: item-detail.php?id=' . $item_id . '&success=claim_approved');
        exit();
    }
} elseif ($action === 'reject') {
    if (updateClaimStatus($claim_id, 'rejected')) {
        // Send notification to claimant
        $message = "Your claim for '" . $claim['item_title'] . "' has been REJECTED.";
        createNotification($claim['claimant_id'], $message, 'claim_rejected');

        header('Location: item-detail.php?id=' . $item_id . '&success=claim_rejected');
        exit();
    }
}

header('Location: item-detail.php?id=' . $item_id . '&error=claim_failed');
exit();
?>
