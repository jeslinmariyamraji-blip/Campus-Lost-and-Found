<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/functions.php';

$recent_items = getItems();
$recent_items = array_slice($recent_items, 0, 6);

include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section text-center py-5">
    <div class="container">
        <h1 class="display-4 fw-bold">Welcome to Campus Lost & Found</h1>
        <p class="lead">Report lost items or help others find their belongings</p>
        <div class="mt-4">
            <a href="items.php" class="btn btn-light btn-lg me-2">
                <i class="fas fa-search"></i> Browse Items
            </a>
            <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] > 0): ?>
                <a href="post-item.php" class="btn btn-success btn-lg">
                    <i class="fas fa-plus"></i> Report Item
                </a>
            <?php else: ?>
                <a href="register.php" class="btn btn-success btn-lg">
                    <i class="fas fa-user-plus"></i> Get Started
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body py-4">
                        <i class="fas fa-search fa-3x text-primary mb-3"></i>
                        <h5>Find Lost Items</h5>
                        <p class="text-muted">Search through reported lost and found items on campus</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body py-4">
                        <i class="fas fa-flag fa-3x text-success mb-3"></i>
                        <h5>Report Found Items</h5>
                        <p class="text-muted">Help others by reporting items you've found</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body py-4">
                        <i class="fas fa-handshake fa-3x text-warning mb-3"></i>
                        <h5>Claim Items</h5>
                        <p class="text-muted">Submit claims for items that belong to you</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Recent Items -->
<section class="py-5 bg-light">
    <div class="container">
        <h3 class="text-center mb-4">Recent Items</h3>
        <div class="row">
            <?php if (empty($recent_items)): ?>
                <div class="col-12">
                    <div class="alert alert-info text-center">No items posted yet. Be the first to post!</div>
                </div>
            <?php else: ?>
                <?php foreach ($recent_items as $item): ?>
                <div class="col-md-4 col-lg-3 mb-4">
                    <div class="card h-100 shadow-sm">
                        <?php if ($item['image_url'] && file_exists($item['image_url'])): ?>
                            <img src="<?php echo SITE_URL . $item['image_url']; ?>"
                                class="card-img-top"
                                alt="<?php echo htmlspecialchars($item['title']); ?>"
                                style="height: 180px; object-fit: cover;">
                        <?php else: ?>
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center"
                                style="height: 180px;">
                                <i class="fas fa-image fa-3x text-secondary"></i>
                            </div>
                        <?php endif; ?>
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <h6 class="card-title"><?php echo htmlspecialchars($item['title']); ?></h6>
                                <span class="badge <?php echo $item['type'] === 'lost' ? 'bg-danger' : 'bg-success'; ?>">
                                    <?php echo strtoupper($item['type']); ?>
                                </span>
                            </div>
                            <p class="card-text small text-muted">
                                <?php echo htmlspecialchars(substr($item['description'], 0, 60)); ?>...
                            </p>
                            <p class="card-text small">
                                <i class="fas fa-map-marker-alt text-primary"></i>
                                <?php echo htmlspecialchars($item['location']); ?>
                            </p>
                        </div>
                        <div class="card-footer bg-transparent">
                            <a href="item-detail.php?id=<?php echo $item['id']; ?>" class="btn btn-primary btn-sm w-100">View Details</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
