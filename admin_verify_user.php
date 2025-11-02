<?php
require_once 'config.php';

// Check if user is admin
if (!isLoggedIn() || !isAdmin()) {
    header('Location: login.php');
    exit;
}

$message = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id'])) {
    $user_id = (int)$_POST['user_id'];
    
    $conn = getConnection();
    $stmt = $conn->prepare("UPDATE users SET verified = TRUE WHERE id = ? AND role != 'admin'");
    $stmt->bind_param("i", $user_id);
    
    if ($stmt->execute() && $stmt->affected_rows > 0) {
        $success = true;
        $message = 'User verified successfully!';
        
        // Create notification for the user
        createNotification($user_id, null, 'Account Verified by Admin', 'Your account has been manually verified by an administrator. You can now submit IP applications.');
    } else {
        $message = 'Failed to verify user or user already verified.';
    }
    
    $stmt->close();
    $conn->close();
}

// Get all unverified users
$conn = getConnection();
$stmt = $conn->prepare("SELECT id, fullname, email, created_at FROM users WHERE verified = FALSE AND role != 'admin' ORDER BY created_at DESC");
$stmt->execute();
$unverified_users = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();

$page_title = 'Verify Users - CHMSU IP System';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container-fluid">
        <div class="row">
            <?php include 'includes/sidebar.php'; ?>
            
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">
                        <i class="fas fa-user-check me-2"></i>Verify Users
                    </h1>
                </div>
                
                <?php if ($message): ?>
                    <div class="alert <?php echo $success ? 'alert-success' : 'alert-danger'; ?> alert-dismissible fade show">
                        <i class="fas fa-<?php echo $success ? 'check-circle' : 'exclamation-circle'; ?> me-2"></i>
                        <?php echo $message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-users me-2"></i>Unverified Users
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($unverified_users)): ?>
                            <div class="text-center py-4">
                                <i class="fas fa-check-circle text-success" style="font-size: 3rem;"></i>
                                <h4 class="mt-3">All Users Verified</h4>
                                <p class="text-muted">There are no unverified users at the moment.</p>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Full Name</th>
                                            <th>Email</th>
                                            <th>Registration Date</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($unverified_users as $user): ?>
                                            <tr>
                                                <td>
                                                    <i class="fas fa-user me-2"></i>
                                                    <?php echo htmlspecialchars($user['fullname']); ?>
                                                </td>
                                                <td>
                                                    <i class="fas fa-envelope me-2"></i>
                                                    <?php echo htmlspecialchars($user['email']); ?>
                                                </td>
                                                <td>
                                                    <i class="fas fa-calendar me-2"></i>
                                                    <?php echo formatDateTime($user['created_at']); ?>
                                                </td>
                                                <td>
                                                    <form method="POST" style="display: inline;">
                                                        <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                        <button type="submit" class="btn btn-success btn-sm" 
                                                                onclick="return confirm('Are you sure you want to verify this user?')">
                                                            <i class="fas fa-check me-1"></i>Verify
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </main>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
