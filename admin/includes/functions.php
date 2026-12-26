<?php
require_once 'config.php';

// ============ USER FUNCTIONS ============

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']) && $_SESSION['user_id'] > 0;
}

// Check if user is admin
function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

// Get user by ID
function getUserById($id) {
    global $conn;
    $sql = "SELECT * FROM users WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($result);
}

// Get user by email
function getUserByEmail($email) {
    global $conn;
    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($result);
}

// ============ ITEM FUNCTIONS ============

// Get all items with filters
function getItems($filters = []) {
    global $conn;
    $sql = "SELECT i.*, u.name as reporter_name, u.email as reporter_email
            FROM items i
            JOIN users u ON i.user_id = u.id
            WHERE 1=1";
    $params = [];
    $types = "";

    if (!empty($filters['type'])) {
        $sql .= " AND i.type = ?";
        $params[] = $filters['type'];
        $types .= "s";
    }

    if (!empty($filters['category'])) {
        $sql .= " AND i.category = ?";
        $params[] = $filters['category'];
        $types .= "s";
    }

    if (!empty($filters['location'])) {
        $sql .= " AND i.location LIKE ?";
        $params[] = "%" . $filters['location'] . "%";
        $types .= "s";
    }

    if (!empty($filters['search'])) {
        $sql .= " AND (i.title LIKE ? OR i.description LIKE ?)";
        $params[] = "%" . $filters['search'] . "%";
        $params[] = "%" . $filters['search'] . "%";
        $types .= "ss";
    }

    if (!empty($filters['status'])) {
        $sql .= " AND i.status = ?";
        $params[] = $filters['status'];
        $types .= "s";
    }

    $sql .= " ORDER BY i.created_at DESC";

    $stmt = mysqli_prepare($conn, $sql);
    if (!empty($params)) {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

// Get user's items
function getUserItems($user_id) {
    global $conn;
    $sql = "SELECT i.*, u.name as reporter_name, u.email as reporter_email
            FROM items i
            JOIN users u ON i.user_id = u.id
            WHERE i.user_id = ?
            ORDER BY i.created_at DESC";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

// Get item by ID
function getItemById($id) {
    global $conn;
    $sql = "SELECT i.*, u.name as reporter_name, u.email as reporter_email
            FROM items i
            JOIN users u ON i.user_id = u.id
            WHERE i.id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($result);
}

// Create item
function createItem($data) {
    global $conn;
    $sql = "INSERT INTO items (user_id, title, description, category, type, location, image_url, date_reported)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "isssssss",
        $data['user_id'],
        $data['title'],
        $data['description'],
        $data['category'],
        $data['type'],
        $data['location'],
        $data['image_url'],
        $data['date_reported']
    );
    return mysqli_stmt_execute($stmt);
}

// Update item status
function updateItemStatus($item_id, $status) {
    global $conn;
    $sql = "UPDATE items SET status = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "si", $status, $item_id);
    return mysqli_stmt_execute($stmt);
}

// ============ CLAIM FUNCTIONS ============

// Create claim
function createClaim($data) {
    global $conn;
    $sql = "INSERT INTO claims (item_id, claimant_id, message) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "iis",
        $data['item_id'],
        $data['claimant_id'],
        $data['message']
    );
    return mysqli_stmt_execute($stmt);
}

// Get claims for an item
function getClaimsByItemId($item_id) {
    global $conn;
    $sql = "SELECT c.*, u.name as claimant_name, u.email as claimant_email
            FROM claims c
            JOIN users u ON c.claimant_id = u.id
            WHERE c.item_id = ?
            ORDER BY c.created_at DESC";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $item_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

// Get user's claims
function getUserClaims($user_id) {
    global $conn;
    $sql = "SELECT c.*, i.title as item_title, i.type as item_type, i.image_url, u.name as owner_name
            FROM claims c
            JOIN items i ON c.item_id = i.id
            JOIN users u ON i.user_id = u.id
            WHERE c.claimant_id = ?
            ORDER BY c.created_at DESC";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

// Get claims for items posted by user
function getClaimsForUserItems($user_id) {
    global $conn;
    $sql = "SELECT c.*, i.title as item_title, i.type as item_type, u.name as claimant_name, u.email as claimant_email
            FROM claims c
            JOIN items i ON c.item_id = i.id
            JOIN users u ON c.claimant_id = u.id
            WHERE i.user_id = ?
            ORDER BY c.created_at DESC";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

// Update claim status
function updateClaimStatus($claim_id, $status) {
    global $conn;
    $sql = "UPDATE claims SET status = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "si", $status, $claim_id);
    return mysqli_stmt_execute($stmt);
}

// ============ NOTIFICATION FUNCTIONS ============

// Create notification
function createNotification($user_id, $message, $type = 'general') {
    global $conn;
    $sql = "INSERT INTO notifications (user_id, message, type) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "iss", $user_id, $message, $type);
    return mysqli_stmt_execute($stmt);
}

// Get user notifications
function getUserNotifications($user_id) {
    global $conn;
    $sql = "SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 50";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

// Mark notification as read
function markNotificationRead($notification_id) {
    global $conn;
    $sql = "UPDATE notifications SET is_read = 1 WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $notification_id);
    return mysqli_stmt_execute($stmt);
}

// Get unread notification count
function getUnreadNotificationCount($user_id) {
    global $conn;
    $sql = "SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND is_read = 0";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    return $row['count'];
}

// ============ STATS FUNCTIONS ============

// Get stats for dashboard
function getStats($user_id = null) {
    global $conn;
    $stats = [];

    if ($user_id) {
        // User stats
        $sql = "SELECT COUNT(*) as total FROM items WHERE user_id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $stats['total_items'] = mysqli_fetch_assoc($result)['total'];

        $sql = "SELECT COUNT(*) as pending FROM items WHERE user_id = ? AND status = 'pending'";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $stats['pending_items'] = mysqli_fetch_assoc($result)['pending'];

        $sql = "SELECT COUNT(*) as claims FROM claims WHERE claimant_id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $stats['total_claims'] = mysqli_fetch_assoc($result)['claims'];
    } else {
        // Admin stats
        $sql = "SELECT COUNT(*) as total FROM items";
        $result = mysqli_query($conn, $sql);
        $stats['total_items'] = mysqli_fetch_assoc($result)['total'];

        $sql = "SELECT COUNT(*) as lost FROM items WHERE type = 'lost'";
        $result = mysqli_query($conn, $sql);
        $stats['lost_items'] = mysqli_fetch_assoc($result)['lost'];

        $sql = "SELECT COUNT(*) as found FROM items WHERE type = 'found'";
        $result = mysqli_query($conn, $sql);
        $stats['found_items'] = mysqli_fetch_assoc($result)['found'];

        $sql = "SELECT COUNT(*) as resolved FROM items WHERE status = 'resolved'";
        $result = mysqli_query($conn, $sql);
        $stats['resolved_items'] = mysqli_fetch_assoc($result)['resolved'];

        $sql = "SELECT COUNT(*) as pending_claims FROM claims WHERE status = 'pending'";
        $result = mysqli_query($conn, $sql);
        $stats['pending_claims'] = mysqli_fetch_assoc($result)['pending_claims'];

        $sql = "SELECT COUNT(*) as users FROM users WHERE role = 'student'";
        $result = mysqli_query($conn, $sql);
        $stats['total_users'] = mysqli_fetch_assoc($result)['users'];
    }

    return $stats;
}

// ============ EMAIL FUNCTIONS ============

// Send email using SMTP (with PHPMailer)
function sendEmailSMTP($to, $subject, $message) {
    // Check if PHPMailer files exist
    $phpmailer_path = 'PHPMailer/src/PHPMailer.php';
    if (!file_exists($phpmailer_path)) {
        error_log("PHPMailer not found at: " . $phpmailer_path);
        return false;
    }

    require_once 'PHPMailer/src/Exception.php';
    require_once 'PHPMailer/src/PHPMailer.php';
    require_once 'PHPMailer/src/SMTP.php';

    try {
        // Create PHPMailer object with full namespace
        $mail = new \PHPMailer\PHPMailer\PHPMailer(true);

        // Server settings
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USER;
        $mail->Password   = SMTP_PASS;
        $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = SMTP_PORT;
        $mail->SMTPDebug  = 0;

        // Recipients
        $mail->setFrom(SMTP_FROM, SMTP_FROM_NAME);
        $mail->addAddress($to);

        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $message;
        $mail->AltBody = strip_tags($message);

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Email error: " . $e->getMessage());
        return false;
    }
}

// Send password reset email
function sendPasswordResetEmail($email, $token) {
    $reset_link = SITE_URL . 'reset-password.php?token=' . $token;

    $subject = "Password Reset - " . SITE_NAME;

    $message = "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
            .container { max-width: 600px; margin: 0 auto; background: white; padding: 0; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
            .header { background: #0d6efd; color: white; padding: 20px; text-align: center; border-radius: 10px 10px 0 0; }
            .content { padding: 30px; }
            .button { display: inline-block; background: #0d6efd; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; }
            .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h2>" . SITE_NAME . "</h2>
                <p>Password Reset</p>
            </div>
            <div class='content'>
                <p>Hello,</p>
                <p>We received a request to reset your password for your " . SITE_NAME . " account.</p>
                <p>Click the button below to reset your password:</p>
                <p style='text-align: center;'>
                    <a href='" . $reset_link . "' class='button'>Reset Password</a>
                </p>
                <p>Or copy and paste this link into your browser:</p>
                <p><a href='" . $reset_link . "'>" . $reset_link . "</a></p>
                <p>This link will expire in 1 hour.</p>
                <p>If you did not request this, please ignore this email.</p>
            </div>
            <div class='footer'>
                <p>&copy; " . date('Y') . " " . SITE_NAME . ". All rights reserved.</p>
            </div>
        </div>
    </body>
    </html>
    ";

    return sendEmailSMTP($email, $subject, $message);
}

// Send claim notification email
function sendClaimNotificationEmail($claimant_email, $claimant_name, $item_title, $status, $owner_email = '', $owner_name = '') {
    $subject = "Claim " . ucfirst($status) . " - " . $item_title;

    $status_color = $status === 'approved' ? '#198754' : '#dc3545';
    $status_icon = $status === 'approved' ? '✅' : '❌';
    $status_message = $status === 'approved'
        ? "Your claim for <strong>'" . $item_title . "'</strong> has been <strong>APPROVED</strong>!"
        : "Your claim for <strong>'" . $item_title . "'</strong> has been <strong>REJECTED</strong>.";

    $action_message = $status === 'approved'
        ? "Please contact the item owner to collect your item."
        : "If you believe this is a mistake, please contact the admin.";

    $message = "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
            .container { max-width: 600px; margin: 0 auto; background: white; padding: 0; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
            .header { background: " . $status_color . "; color: white; padding: 20px; text-align: center; border-radius: 10px 10px 0 0; }
            .content { padding: 30px; }
            .button { display: inline-block; background: #0d6efd; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; }
            .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h2>" . $status_icon . " Claim " . ucfirst($status) . "</h2>
                <p>" . SITE_NAME . "</p>
            </div>
            <div class='content'>
                <p>Dear " . htmlspecialchars($claimant_name) . ",</p>
                <p>" . $status_message . "</p>
                <p>" . $action_message . "</p>
                <p><strong>Item:</strong> " . htmlspecialchars($item_title) . "</p>
                <p style='text-align: center;'>
                    <a href='" . SITE_URL . "items.php' class='button'>View Items</a>
                </p>
            </div>
            <div class='footer'>
                <p>&copy; " . date('Y') . " " . SITE_NAME . ". All rights reserved.</p>
            </div>
        </div>
    </body>
    </html>
    ";

    return sendEmailSMTP($claimant_email, $subject, $message);
}

// ============ PASSWORD RESET FUNCTIONS ============

// Generate reset token
function generateResetToken() {
    return bin2hex(random_bytes(32));
}

// Set reset token for user
function setResetToken($email) {
    global $conn;
    $token = generateResetToken();
    $expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));

    $sql = "UPDATE users SET reset_token = ?, reset_token_expiry = ? WHERE email = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sss", $token, $expiry, $email);

    if (mysqli_stmt_execute($stmt)) {
        return $token;
    }
    return false;
}

// Validate reset token
function validateResetToken($token) {
    global $conn;
    $sql = "SELECT * FROM users WHERE reset_token = ? AND reset_token_expiry > NOW()";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $token);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($result);
}

// Update user password
function updateUserPassword($user_id, $new_password) {
    global $conn;
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    $sql = "UPDATE users SET password = ?, reset_token = NULL, reset_token_expiry = NULL WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "si", $hashed_password, $user_id);
    return mysqli_stmt_execute($stmt);
}
?>
