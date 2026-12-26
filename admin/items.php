<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

// Check if logged in and is admin
if (!isLoggedIn() || !isAdmin()) {
    header('Location: ../login.php');
    exit();
}

include '../includes/header.php';
?>

<div class="container mt-4">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 mb-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-cog"></i> Admin Menu</h5>
                    <hr>
                    <div class="list-group">
                        <a href="index.php" class="list-group-item list-group-item-action">
                            <i class="fas fa-dashboard"></i> Dashboard
                        </a>
                        <a href="items.php" class="list-group-item list-group-item-action active">
                            <i class="fas fa-box"></i> All Items
                        </a>
                        <a href="claims.php" class="list-group-item list-group-item-action">
                            <i class="fas fa-handshake"></i> Claims
                        </a>
                        <a href="users.php" class="list-group-item list-group-item-action">
                            <i class="fas fa-users"></i> Users
                        </a>
                        <a href="../logout.php" class="list-group-item list-group-item-action text-danger">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-9">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-box"></i> All Items</h5>
                </div>
                <div class="card-body">
                    <?php
                    $sql = "SELECT i.*, u.name as reporter_name, u.email as reporter_email
                            FROM items i
                            JOIN users u ON i.user_id = u.id
                            ORDER BY i.created_at DESC";
                    $result = mysqli_query($conn, $sql);
                    $items = mysqli_fetch_all($result, MYSQLI_ASSOC);
                    ?>

                    <?php if (empty($items)): ?>
                        <p class="text-muted text-center my-3">No items found.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Title</th>
                                        <th>Type</th>
                                        <th>Location</th>
                                        <th>Reported By</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($items as $item): ?>
                                    <tr>
                                        <td>#<?php echo $item['id']; ?></td>
                                        <td><?php echo htmlspecialchars($item['title']); ?></td>
                                        <td>
                                            <span class="badge <?php echo $item['type'] === 'lost' ? 'bg-danger' : 'bg-success'; ?>">
                                                <?php echo strtoupper($item['type']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo htmlspecialchars($item['location']); ?></td>
                                        <td><?php echo htmlspecialchars($item['reporter_name']); ?></td>
                                        <td>
                                            <span class="badge <?php
                                                echo $item['status'] === 'resolved' ? 'bg-success' :
                                                    ($item['status'] === 'claimed' ? 'bg-warning' : 'bg-secondary');
                                            ?>">
                                                <?php echo ucfirst($item['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('d M Y', strtotime($item['created_at'])); ?></td>
                                        <td>
                                            <a href="../item-detail.php?id=<?php echo $item['id']; ?>" class="btn btn-sm btn-primary">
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

<?php include '../includes/footer.php'; ?>
