<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Get item ID
$item_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$item = getItemById($item_id);

if (!$item) {
    header('Location: items.php');
    exit();
}

$claims = getClaimsByItemId($item_id);
$error = '';
$success = '';

// Handle claim submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['claim_item'])) {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }

    $message = mysqli_real_escape_string($conn, $_POST['message']);

    if (empty($message)) {
        $error = 'Please provide a message explaining why this item belongs to you.';
    } else {
        $claim_data = [
            'item_id' => $item_id,
            'claimant_id' => $_SESSION['user_id'],
            'message' => $message
        ];

        if (createClaim($claim_data)) {
            // Create notification for item owner
            $owner_id = $item['user_id'];
            $message_text = "New claim received for your item: " . $item['title'] . " by " . $_SESSION['user_name'];
            createNotification($owner_id, $message_text, 'claim');

            $success = 'Your claim has been submitted successfully! The owner will review it.';
        } else {
            $error = 'Failed to submit claim. Please try again.';
        }
    }
}

include 'includes/header.php';
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <!-- Item Details -->
            <div class="card shadow-sm mb-4">
                <?php if ($item['image_url'] && file_exists($item['image_url'])): ?>
                    <img src="<?php echo SITE_URL . $item['image_url']; ?>"
                        class="card-img-top"
                        alt="<?php echo htmlspecialchars($item['title']); ?>"
                        style="max-height: 400px; object-fit: cover;">
                <?php endif; ?>

                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h2><?php echo htmlspecialchars($item['title']); ?></h2>
                        <span class="badge <?php echo $item['type'] === 'lost' ? 'bg-danger' : 'bg-success'; ?> fs-6">
                            <?php echo strtoupper($item['type']); ?>
                        </span>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p><strong><i class="fas fa-tag"></i> Category:</strong> <?php echo ucfirst($item['category']); ?></p>
                            <p><strong><i class="fas fa-map-marker-alt"></i> Location:</strong> <?php echo htmlspecialchars($item['location']); ?></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong><i class="far fa-calendar-alt"></i> Date:</strong> <?php echo date('d M Y', strtotime($item['date_reported'])); ?></p>
                            <p><strong><i class="fas fa-user"></i> Reported by:</strong> <?php echo htmlspecialchars($item['reporter_name']); ?></p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <h5>Description</h5>
                        <p><?php echo nl2br(htmlspecialchars($item['description'])); ?></p>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <span class="badge <?php
                            echo $item['status'] === 'resolved' ? 'bg-success' :
                                ($item['status'] === 'claimed' ? 'bg-warning' : 'bg-secondary');
                        ?> fs-6">
                            Status: <?php echo ucfirst($item['status']); ?>
                        </span>

                        <?php if (isLoggedIn() && $_SESSION['user_id'] != $item['user_id'] && $item['status'] === 'pending'): ?>
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#claimModal">
                                <i class="fas fa-handshake"></i> Claim This Item
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Claims Section -->
            <?php if (isLoggedIn() && ($_SESSION['user_id'] == $item['user_id'] || isAdmin())): ?>
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-users"></i> Claims (<?php echo count($claims); ?>)</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($claims)): ?>
                        <p class="text-muted text-center my-3">No claims submitted yet.</p>
                    <?php else: ?>
                        <?php foreach ($claims as $claim): ?>
                        <div class="border-bottom py-3">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <strong><?php echo htmlspecialchars($claim['claimant_name']); ?></strong>
                                    <span class="badge <?php
                                        echo $claim['status'] === 'approved' ? 'bg-success' :
                                            ($claim['status'] === 'rejected' ? 'bg-danger' : 'bg-warning');
                                    ?> ms-2">
                                        <?php echo ucfirst($claim['status']); ?>
                                    </span>
                                    <p class="text-muted small mt-1"><?php echo htmlspecialchars($claim['message']); ?></p>
                                    <small class="text-muted">
                                        <?php echo date('d M Y, h:i A', strtotime($claim['created_at'])); ?>
                                    </small>
                                </div>
                                <?php if ($claim['status'] === 'pending' && ($_SESSION['user_id'] == $item['user_id'] || isAdmin())): ?>
                                <div>
                                    <a href="process-claim.php?claim_id=<?php echo $claim['id']; ?>&action=approve&item_id=<?php echo $item_id; ?>"
                                        class="btn btn-sm btn-success"
                                        onclick="return confirm('Approve this claim?')">
                                        <i class="fas fa-check"></i> Approve
                                    </a>
                                    <a href="process-claim.php?claim_id=<?php echo $claim['id']; ?>&action=reject&item_id=<?php echo $item_id; ?>"
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Reject this claim?')">
                                        <i class="fas fa-times"></i> Reject
                                    </a>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Claim Modal -->
<?php if (isLoggedIn() && $_SESSION['user_id'] != $item['user_id'] && $item['status'] === 'pending'): ?>
<div class="modal fade" id="claimModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Claim This Item</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="">
                <div class="modal-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <?php if ($success): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php else: ?>
                        <p>You are claiming: <strong><?php echo htmlspecialchars($item['title']); ?></strong></p>
                        <div class="mb-3">
                            <label for="message" class="form-label">Please explain why this item belongs to you:</label>
                            <textarea class="form-control" id="message" name="message" rows="4" required></textarea>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="modal-footer">
                    <?php if (!$success): ?>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="claim_item" class="btn btn-primary">Submit Claim</button>
                    <?php else: ?>
                        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
