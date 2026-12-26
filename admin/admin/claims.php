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
                        <a href="items.php" class="list-group-item list-group-item-action">
                            <i class="fas fa-box"></i> All Items
                        </a>
                        <a href="claims.php" class="list-group-item list-group-item-action active">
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
                    <h5 class="mb-0"><i class="fas fa-handshake"></i> All Claims</h5>
                </div>
                <div class="card-body">
                    <?php
                    $sql = "SELECT c.*,
                            u.name as claimant_name, u.email as claimant_email,
                            i.title as item_title, i.type as item_type
                            FROM claims c
                            JOIN users u ON c.claimant_id = u.id
                            JOIN items i ON c.item_id = i.id
                            ORDER BY c.created_at DESC";
                    $result = mysqli_query($conn, $sql);
                    $claims = mysqli_fetch_all($result, MYSQLI_ASSOC);
                    ?>

                    <?php if (empty($claims)): ?>
                        <p class="text-muted text-center my-3">No claims found.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Item</th>
                                        <th>Claimant</th>
                                        <th>Message</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($claims as $claim): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($claim['item_title']); ?></td>
                                        <td><?php echo htmlspecialchars($claim['claimant_name']); ?></td>
                                        <td><?php echo htmlspecialchars(substr($claim['message'], 0, 50)); ?>...</td>
                                        <td>
                                            <span class="badge <?php
                                                echo $claim['status'] === 'approved' ? 'bg-success' :
                                                    ($claim['status'] === 'rejected' ? 'bg-danger' : 'bg-warning');
                                            ?>">
                                                <?php echo ucfirst($claim['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('d M Y', strtotime($claim['created_at'])); ?></td>
                                        <td>
                                            <a href="../item-detail.php?id=<?php echo $claim['item_id']; ?>" class="btn btn-sm btn-primary">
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
