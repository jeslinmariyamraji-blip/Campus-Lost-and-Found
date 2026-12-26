<?php
// Make sure session is started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($SITE_NAME) ? $SITE_NAME : 'Campus Lost & Found'; ?></title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="http://localhost/campus_lost_found/assets/css/style.css">
</head>
<body>
    <!-- ======================================== -->
    <!-- CHANGE THIS CLASS TO CHANGE NAV COLOR    -->
    <!-- ======================================== -->
    <!-- Options:                                   -->
    <!-- nav-gradient-purple   - Deep Purple       -->
    <!-- nav-gradient-teal     - Teal & Blue       -->
    <!-- nav-gradient-orange   - Orange            -->
    <!-- nav-gradient-navy     - Dark Navy         -->
    <!-- nav-gradient-green    - Green             -->
    <!-- nav-gradient-rose     - Rose Gold         -->
    <!-- nav-gradient-sunset   - Sunset            -->
    <!-- nav-gradient-cosmic   - Cosmic Purple     -->
    <!-- nav-gradient-ocean    - Ocean Blue        -->
    <!-- nav-gradient-pink     - Vibrant Pink      -->
    <!-- nav-gradient-royal    - Royal Blue & Gold -->
    <!-- nav-gradient-pastel   - Soft Pastel       -->
    <!-- ======================================== -->
  <nav class="navbar navbar-expand-lg navbar-dark shadow-lg nav-gradient-violet">
        <div class="container">
            <!-- Stylish Logo -->
            <a class="navbar-brand" href="http://localhost/campus_lost_found/" style="font-family: 'Poppins', sans-serif;">
                <div class="d-flex align-items-center">
                    <div class="logo-icon me-2">
                        <i class="fas fa-search-location fa-2x"></i>
                    </div>
                    <div>
                        <span class="fw-bold fs-4" style="letter-spacing: -0.5px;">
                            Campus<span style="color: #ffd700;">Lost</span>
                        </span>
                        <span class="fw-bold fs-4" style="letter-spacing: -0.5px;">
                            &amp; <span style="color: #ffd700;">Found</span>
                        </span>
                        <small class="d-block text-light" style="font-size: 0.6rem; opacity: 0.7; letter-spacing: 2px; margin-top: -2px;">
                            <i class="fas fa-graduation-cap"></i> CAMPUS CONNECT
                        </small>
                    </div>
                </div>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <!-- Browse Items - Always Visible -->
                    <li class="nav-item">
                        <a class="nav-link" href="http://localhost/campus_lost_found/items.php">
                            <i class="fas fa-list"></i> Browse Items
                        </a>
                    </li>

                    <?php
                    // Check if user is logged in using session
                    $is_logged_in = isset($_SESSION['user_id']) && $_SESSION['user_id'] > 0;
                    $is_admin = isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
                    ?>

                    <?php if ($is_logged_in): ?>
                        <!-- Post Item - Only for logged in users -->
                        <li class="nav-item">
                            <a class="nav-link" href="http://localhost/campus_lost_found/post-item.php">
                                <i class="fas fa-plus-circle"></i> Post Item
                            </a>
                        </li>

                        <!-- Dashboard - Only for logged in users -->
                        <li class="nav-item">
                            <a class="nav-link" href="http://localhost/campus_lost_found/dashboard.php">
                                <i class="fas fa-user"></i> Dashboard
                            </a>
                        </li>

                        <!-- Admin - Only for admin users -->
                        <?php if ($is_admin): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="http://localhost/campus_lost_found/admin/index.php">
                                    <i class="fas fa-cog"></i> Admin
                                </a>
                            </li>
                        <?php endif; ?>

                        <!-- Logout -->
                        <li class="nav-item">
                            <a class="nav-link text-danger" href="http://localhost/campus_lost_found/logout.php">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a>
                        </li>
                    <?php else: ?>
                        <!-- Login - Only for guests -->
                        <li class="nav-item">
                            <a class="nav-link" href="http://localhost/campus_lost_found/login.php">
                                <i class="fas fa-sign-in-alt"></i> Login
                            </a>
                        </li>

                        <!-- Register - Only for guests -->
                        <li class="nav-item">
                            <a class="nav-link" href="http://localhost/campus_lost_found/register.php">
                                <i class="fas fa-user-plus"></i> Register
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    <main>
