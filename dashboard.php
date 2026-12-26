<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Check if logged in
if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$user = getUserById($user_id);

// Get user's items
$sql = "SELECT * FROM items WHERE user_id = ? ORDER BY created_at DESC";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user_items = mysqli_fetch_all($result, MYSQLI_ASSOC);

// Get user's claims
$sql = "SELECT c.*, i.title as item_title, i.type as item_type
        FROM claims c
        JOIN items i ON c.item_id = i.id
        WHERE c.claimant_id = ?
        ORDER BY c.created_at DESC";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user_claims = mysqli_fetch_all($result, MYSQLI_ASSOC);

// Get notifications
$notifications = getUserNotifications($user_id);

include 'includes/header.php';
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                        style="width: 80px; height: 80px; font-size: 2rem;">
                        <?php echo strtoupper(substr($user['name'], 0, 2)); ?>
                    </div>
                    <h5><?php echo htmlspecialchars($user['name']); ?></h5>
                    <p class="text-muted small"><?php echo htmlspecialchars($user['email']); ?></p>
                    <p class="text-muted small">Roll: <?php echo htmlspecialchars($user['roll_number']); ?></p>
                    <span class="badge bg-primary"><?php echo ucfirst($user['role']); ?></span>
                    <hr>
                    <a href="post-item.php" class="btn btn-success w-100">
                        <i class="fas fa-plus"></i> Post New Item
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-9">
            <!-- Stats -->
            <div class="row mb-4">
                <div class="col-md-4 mb-3">
                    <div class="card bg-primary text-white shadow-sm">
                        <div class="card-body text-center">
                            <h3><?php echo count($user_items); ?></h3>
                            <p class="mb-0">My Items</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card bg-success text-white shadow-sm">
                        <div class="card-body text-center">
                            <h3><?php echo count($user_claims); ?></h3>
                            <p class="mb-0">My Claims</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card bg-warning text-white shadow-sm">
                        <div class="card-body text-center">
                            <h3><?php echo count($notifications); ?></h3>
                            <p class="mb-0">Notifications</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Notifications -->
            <div class="card shadow-sm mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-bell"></i> Notifications</h5>
                </div>
                <div class="card-body" style="max-height: 200px; overflow-y: auto;">
                    <?php if (empty($notifications)): ?>
                        <p class="text-muted text-center my-3">No notifications</p>
                    <?php else: ?>
                        <?php foreach ($notifications as $notif): ?>
                            <div class="border-bottom py-2">
                                <p class="mb-1"><?php echo htmlspecialchars($notif['message']); ?></p>
                                <small class="text-muted"><?php echo date('d M Y, h:i A', strtotime($notif['created_at'])); ?></small>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- My Items -->
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-box"></i> My Items</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($user_items)): ?>
                        <p class="text-muted text-center my-3">You haven't posted any items yet.</p>
                        <div class="text-center">
                            <a href="post-item.php" class="btn btn-primary">Post Your First Item</a>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Type</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($user_items as $item): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($item['title']); ?></td>
                                        <td>
                                            <span class="badge <?php echo $item['type'] === 'lost' ? 'bg-danger' : 'bg-success'; ?>">
                                                <?php echo ucfirst($item['type']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge <?php
                                                echo $item['status'] === 'resolved' ? 'bg-success' :
                                                    ($item['status'] === 'claimed' ? 'bg-warning' : 'bg-secondary');
                                            ?>">
                                                <?php echo ucfirst($item['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('d M Y', strtotime($item['date_reported'])); ?></td>
                                        <td>
                                            <a href="item-detail.php?id=<?php echo $item['id']; ?>" class="btn btn-sm btn-primary">
                                                View
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
