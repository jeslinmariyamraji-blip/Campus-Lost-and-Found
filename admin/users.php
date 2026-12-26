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
                        <a href="claims.php" class="list-group-item list-group-item-action">
                            <i class="fas fa-handshake"></i> Claims
                        </a>
                        <a href="users.php" class="list-group-item list-group-item-action active">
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
                    <h5 class="mb-0"><i class="fas fa-users"></i> All Users</h5>
                </div>
                <div class="card-body">
                    <?php
                    $sql = "SELECT * FROM users ORDER BY created_at DESC";
                    $result = mysqli_query($conn, $sql);
                    $users = mysqli_fetch_all($result, MYSQLI_ASSOC);
                    ?>

                    <?php if (empty($users)): ?>
                        <p class="text-muted text-center my-3">No users found.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Roll Number</th>
                                        <th>Role</th>
                                        <th>Joined</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($users as $user): ?>
                                    <tr>
                                        <td>#<?php echo $user['id']; ?></td>
                                        <td><?php echo htmlspecialchars($user['name']); ?></td>
                                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                                        <td><?php echo htmlspecialchars($user['roll_number']); ?></td>
                                        <td>
                                            <span class="badge <?php echo $user['role'] === 'admin' ? 'bg-danger' : 'bg-primary'; ?>">
                                                <?php echo ucfirst($user['role']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('d M Y', strtotime($user['created_at'])); ?></td>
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
