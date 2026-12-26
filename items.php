<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/functions.php';

$items = getItems();

include 'includes/header.php';
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-list"></i> Browse Items</h2>
        <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] > 0): ?>
            <a href="post-item.php" class="btn btn-success">
                <i class="fas fa-plus"></i> Post New Item
            </a>
        <?php endif; ?>
    </div>

    <div class="row">
        <?php if (empty($items)): ?>
            <div class="col-12">
                <div class="alert alert-info text-center py-5">
                    <i class="fas fa-search fa-3x d-block mb-3"></i>
                    <h4>No items found</h4>
                    <p>Be the first to <a href="post-item.php">post an item</a>!</p>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($items as $item): ?>
            <div class="col-md-4 col-lg-3 mb-4">
                <div class="card h-100 shadow-sm item-card position-relative">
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
                    <span class="badge <?php echo $item['type'] === 'lost' ? 'bg-danger' : 'bg-success'; ?>">
                        <?php echo strtoupper($item['type']); ?>
                    </span>
                    <div class="card-body">
                        <h6 class="card-title"><?php echo htmlspecialchars($item['title']); ?></h6>
                        <p class="card-text small text-muted">
                            <?php echo htmlspecialchars(substr($item['description'], 0, 60)); ?>...
                        </p>
                        <p class="card-text small">
                            <i class="fas fa-map-marker-alt text-primary"></i>
                            <?php echo htmlspecialchars($item['location']); ?>
                        </p>
                        <p class="card-text small text-muted">
                            <i class="far fa-calendar-alt"></i>
                            <?php echo date('d M Y', strtotime($item['date_reported'])); ?>
                        </p>
                    </div>
                    <div class="card-footer bg-transparent">
                        <a href="item-detail.php?id=<?php echo $item['id']; ?>" class="btn btn-primary btn-sm w-100">
                            <i class="fas fa-eye"></i> View Details
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
