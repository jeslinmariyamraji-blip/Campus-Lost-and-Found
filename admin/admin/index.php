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
                        <a href="index.php" class="list-group-item list-group-item-action active">
                            <i class="fas fa-dashboard"></i> Dashboard
                        </a>
                        <a href="items.php" class="list-group-item list-group-item-action">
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
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-dashboard"></i> Admin Dashboard</h2>
                <span class="text-muted">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</span>
            </div>

            <!-- Stats Cards -->
            <div class="row">
                <?php
                // Get statistics
                $stats = [];

                // Total items
                $sql = "SELECT COUNT(*) as count FROM items";
                $result = mysqli_query($conn, $sql);
                $stats['total_items'] = mysqli_fetch_assoc($result)['count'];

                // Lost items
                $sql = "SELECT COUNT(*) as count FROM items WHERE type = 'lost'";
                $result = mysqli_query($conn, $sql);
                $stats['lost_items'] = mysqli_fetch_assoc($result)['count'];

                // Found items
                $sql = "SELECT COUNT(*) as count FROM items WHERE type = 'found'";
                $result = mysqli_query($conn, $sql);
                $stats['found_items'] = mysqli_fetch_assoc($result)['count'];

                // Resolved items
                $sql = "SELECT COUNT(*) as count FROM items WHERE status = 'resolved'";
                $result = mysqli_query($conn, $sql);
                $stats['resolved_items'] = mysqli_fetch_assoc($result)['count'];

                // Pending claims
                $sql = "SELECT COUNT(*) as count FROM claims WHERE status = 'pending'";
                $result = mysqli_query($conn, $sql);
                $stats['pending_claims'] = mysqli_fetch_assoc($result)['count'];

                // Total users
                $sql = "SELECT COUNT(*) as count FROM users WHERE role = 'student'";
                $result = mysqli_query($conn, $sql);
                $stats['total_users'] = mysqli_fetch_assoc($result)['count'];
                ?>

                <div class="col-md-4 col-6 mb-3">
                    <div class="card bg-primary text-white shadow-sm">
                        <div class="card-body text-center">
                            <h3><?php echo $stats['total_items']; ?></h3>
                            <p class="mb-0">Total Items</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 col-6 mb-3">
                    <div class="card bg-danger text-white shadow-sm">
                        <div class="card-body text-center">
                            <h3><?php echo $stats['lost_items']; ?></h3>
                            <p class="mb-0">Lost Items</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 col-6 mb-3">
                    <div class="card bg-success text-white shadow-sm">
                        <div class="card-body text-center">
                            <h3><?php echo $stats['found_items']; ?></h3>
                            <p class="mb-0">Found Items</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 col-6 mb-3">
                    <div class="card bg-info text-white shadow-sm">
                        <div class="card-body text-center">
                            <h3><?php echo $stats['resolved_items']; ?></h3>
                            <p class="mb-0">Resolved Items</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 col-6 mb-3">
                    <div class="card bg-warning text-white shadow-sm">
                        <div class="card-body text-center">
                            <h3><?php echo $stats['pending_claims']; ?></h3>
                            <p class="mb-0">Pending Claims</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 col-6 mb-3">
                    <div class="card bg-secondary text-white shadow-sm">
                        <div class="card-body text-center">
                            <h3><?php echo $stats['total_users']; ?></h3>
                            <p class="mb-0">Total Users</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Items -->
            <div class="card shadow-sm mt-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-clock"></i> Recent Items</h5>
                </div>
                <div class="card-body">
                    <?php
                    $sql = "SELECT i.*, u.name as reporter_name
                            FROM items i
                            JOIN users u ON i.user_id = u.id
                            ORDER BY i.created_at DESC LIMIT 5";
                    $result = mysqli_query($conn, $sql);
                    $recent_items = mysqli_fetch_all($result, MYSQLI_ASSOC);
                    ?>

                    <?php if (empty($recent_items)): ?>
                        <p class="text-muted text-center my-3">No items found.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Type</th>
                                        <th>Reported By</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_items as $item): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($item['title']); ?></td>
                                        <td>
                                            <span class="badge <?php echo $item['type'] === 'lost' ? 'bg-danger' : 'bg-success'; ?>">
                                                <?php echo strtoupper($item['type']); ?>
                                            </span>
                                        </td>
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

            <!-- Recent Claims -->
            <div class="card shadow-sm mt-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-handshake"></i> Recent Claims</h5>
                </div>
                <div class="card-body">
                    <?php
                    $sql = "SELECT c.*, u.name as claimant_name, i.title as item_title
                            FROM claims c
                            JOIN users u ON c.claimant_id = u.id
                            JOIN items i ON c.item_id = i.id
                            ORDER BY c.created_at DESC LIMIT 5";
                    $result = mysqli_query($conn, $sql);
                    $recent_claims = mysqli_fetch_all($result, MYSQLI_ASSOC);
                    ?>

                    <?php if (empty($recent_claims)): ?>
                        <p class="text-muted text-center my-3">No claims found.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Item</th>
                                        <th>Claimant</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_claims as $claim): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($claim['item_title']); ?></td>
                                        <td><?php echo htmlspecialchars($claim['claimant_name']); ?></td>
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
