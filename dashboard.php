<?php
require_once 'config.php';
requireLogin();
requireApplicant();

$conn = getConnection();
$user_id = $_SESSION['user_id'];

// Get user statistics with updated status values
$stats_query = "SELECT 
    COUNT(*) as total_applications,
    SUM(CASE WHEN status = 'Submitted' THEN 1 ELSE 0 END) as submitted,
    SUM(CASE WHEN status = 'Complete' THEN 1 ELSE 0 END) as complete,
    SUM(CASE WHEN status = 'Incomplete' THEN 1 ELSE 0 END) as incomplete,
    SUM(CASE WHEN status = 'Approved' OR status = 'Approved - For IPOPhil Submission' THEN 1 ELSE 0 END) as approved,
    SUM(CASE WHEN status = 'Rejected' THEN 1 ELSE 0 END) as rejected
    FROM applications WHERE user_id = ?";
$stmt = $conn->prepare($stats_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stats = $stmt->get_result()->fetch_assoc();

// Get recent applications
$apps_query = "SELECT * FROM applications WHERE user_id = ? ORDER BY created_at DESC LIMIT 5";
$stmt = $conn->prepare($apps_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$recent_apps = $stmt->get_result();

// Get recent notifications
$notif_query = "SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 5";
$stmt = $conn->prepare($notif_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$notifications = $stmt->get_result();

// Get recent activity
$activity_query = "SELECT al.*, a.title FROM activity_log al 
                   JOIN applications a ON al.application_id = a.id 
                   WHERE a.user_id = ? 
                   ORDER BY al.timestamp DESC LIMIT 5";
$stmt = $conn->prepare($activity_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$activities = $stmt->get_result();

$page_title = 'Dashboard - CHMSU IP System';
include 'includes/header.php';
?>

<div class="container mt-4">
    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="bg-chmsu text-white p-4 rounded">
                <h2 class="mb-1">Welcome back, <?php echo $_SESSION['first_name'] . ' ' . $_SESSION['last_name']; ?>!</h2>
                <p class="mb-0 opacity-75">Manage your intellectual property applications</p>
            </div>
        </div>
    </div>
    
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="stat-number"><?php echo $stats['total_applications'] ?? 0; ?></p>
                        <p class="stat-label">Total Applications</p>
                    </div>
                    <i class="fas fa-file-alt fa-2x text-chmsu"></i>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="stat-number"><?php echo ($stats['submitted'] ?? 0) + ($stats['complete'] ?? 0) + ($stats['incomplete'] ?? 0); ?></p>
                        <p class="stat-label">Under Review</p>
                    </div>
                    <i class="fas fa-clock fa-2x text-warning"></i>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="stat-number"><?php echo $stats['approved'] ?? 0; ?></p>
                        <p class="stat-label">Approved</p>
                    </div>
                    <i class="fas fa-check-circle fa-2x text-success"></i>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="stat-number"><?php echo $stats['rejected'] ?? 0; ?></p>
                        <p class="stat-label">Rejected</p>
                    </div>
                    <i class="fas fa-times-circle fa-2x text-danger"></i>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 col-lg-3 mb-3">
                            <a href="submit_application.php" class="btn btn-chmsu w-100">
                                <i class="fas fa-plus me-2"></i>New Application
                            </a>
                        </div>
                        <div class="col-md-6 col-lg-3 mb-3">
                            <button class="btn btn-outline-secondary w-100" onclick="location.reload()">
                                <i class="fas fa-sync-alt me-2"></i>Refresh Status
                            </button>
                        </div>
                        <div class="col-md-6 col-lg-3 mb-3">
                            <a href="my_applications.php" class="btn btn-outline-info w-100">
                                <i class="fas fa-list me-2"></i>View All
                            </a>
                        </div>
                        <div class="col-md-6 col-lg-3 mb-3">
                            <a href="help.php" class="btn btn-outline-warning w-100">
                                <i class="fas fa-question-circle me-2"></i>Get Help
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <!-- Recent Applications -->
        <div class="col-lg-8 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-file-alt me-2"></i>Recent Applications</h5>
                    <a href="my_applications.php" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body">
                    <?php if ($recent_apps->num_rows > 0): ?>
                        <?php while ($app = $recent_apps->fetch_assoc()): ?>
                            <div class="application-card card mb-3">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <h6 class="card-title mb-1"><?php echo htmlspecialchars($app['title']); ?></h6>
                                            <p class="text-muted small mb-2">
                                                <i class="fas fa-tag me-1"></i><?php echo $app['ip_type']; ?>
                                                <i class="fas fa-calendar ms-3 me-1"></i><?php echo formatDate($app['submitted_date']); ?>
                                                <i class="fas fa-barcode ms-3 me-1"></i><?php echo $app['application_number']; ?>
                                            </p>
                                            <p class="card-text small mb-0">
                                                <?php echo htmlspecialchars(substr($app['description'], 0, 100)) . '...'; ?>
                                            </p>
                                        </div>
                                        <div class="text-end">
                                            <?php echo getStatusBadge($app['status']); ?>
                                            <div class="mt-2">
                                                <a href="view_application.php?id=<?php echo $app['id']; ?>" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No applications yet.</p>
                            <a href="submit_application.php" class="btn btn-chmsu">Submit Your First Application</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Notifications & Activity -->
        <div class="col-lg-4">
            <!-- Notifications -->
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-bell me-2"></i>Recent Notifications</h6>
                </div>
                <div class="card-body p-0">
                    <?php if ($notifications->num_rows > 0): ?>
                        <?php while ($notif = $notifications->fetch_assoc()): ?>
                            <div class="notification-item p-3 border-bottom <?php echo !$notif['is_read'] ? 'unread' : ''; ?>">
                                <h6 class="mb-1 small"><?php echo htmlspecialchars($notif['title']); ?></h6>
                                <p class="mb-1 small text-muted"><?php echo htmlspecialchars($notif['message']); ?></p>
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i><?php echo formatDate($notif['created_at'], 'M d, H:i'); ?>
                                </small>
                            </div>
                        <?php endwhile; ?>
                        <div class="p-2 text-center">
                            <a href="notifications.php" class="btn btn-sm btn-outline-primary">View All</a>
                        </div>
                    <?php else: ?>
                        <div class="p-3 text-center text-muted">
                            <i class="fas fa-bell-slash mb-2"></i>
                            <p class="mb-0 small">No notifications</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Recent Activity -->
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-history me-2"></i>Recent Activity</h6>
                </div>
                <div class="card-body">
                    <div class="activity-timeline">
                        <?php if ($activities->num_rows > 0): ?>
                            <?php while ($activity = $activities->fetch_assoc()): ?>
                                <div class="activity-item">
                                    <small class="text-muted d-block mb-1">
                                        <?php echo formatDateTime($activity['timestamp'], 'M d, Y H:i'); ?>
                                    </small>
                                    <p class="mb-1 small"><strong><?php echo htmlspecialchars($activity['action']); ?></strong></p>
                                    <p class="mb-0 small text-muted">
                                        Application: <?php echo htmlspecialchars($activity['title']); ?>
                                    </p>
                                    <?php if ($activity['details']): ?>
                                        <p class="mb-0 small text-info">
                                            <?php echo htmlspecialchars($activity['details']); ?>
                                        </p>
                                    <?php endif; ?>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div class="text-center text-muted py-3">
                                <i class="fas fa-history mb-2"></i>
                                <p class="mb-0 small">No activity yet</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$stmt->close();
$conn->close();
include 'includes/footer.php';
?>
