<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/functions.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    if (empty($email)) {
        $error = 'Please enter your email address';
    } else {
        // Check if user exists
        $user = getUserByEmail($email);

        if ($user) {
            // Generate reset token
            $token = setResetToken($email);

            if ($token) {
                // Send reset email
                if (sendPasswordResetEmail($email, $token)) {
                    $success = 'Password reset link has been sent to your email. Please check your inbox.';
                } else {
                    $error = 'Failed to send email. Please make sure SMTP is configured correctly.';
                }
            } else {
                $error = 'Failed to generate reset token. Please try again.';
            }
        } else {
            $error = 'No account found with this email address.';
        }
    }
}

include 'includes/header.php';
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow">
                <div class="card-body">
                    <h3 class="text-center mb-4">
                        <i class="fas fa-key"></i> Forgot Password
                    </h3>
                    <p class="text-muted text-center">
                        Enter your email address and we'll send you a link to reset your password.
                    </p>

                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if ($success): ?>
                        <div class="alert alert-success alert-dismissible fade show">
                            <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <div class="text-center mt-3">
                            <a href="login.php" class="btn btn-primary">
                                <i class="fas fa-sign-in-alt"></i> Back to Login
                            </a>
                        </div>
                    <?php else: ?>
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="email" class="form-label">
                                    <i class="fas fa-envelope"></i> Email Address
                                </label>
                                <input type="email" class="form-control" id="email" name="email"
                                       placeholder="Enter your registered email" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-paper-plane"></i> Send Reset Link
                            </button>
                        </form>
                        <div class="text-center mt-3">
                            <p>
                                <a href="login.php" class="text-decoration-none">
                                    <i class="fas fa-arrow-left"></i> Back to Login
                                </a>
                            </p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
