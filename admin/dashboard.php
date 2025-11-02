<?php
require_once '../config.php';
requireAdmin();

$conn = getConnection();

// Get overall statistics
$stats_query = "SELECT 
    COUNT(*) as total_applications,
    COUNT(DISTINCT user_id) as total_users,
    SUM(CASE WHEN status = 'Submitted' THEN 1 ELSE 0 END) as submitted,
    SUM(CASE WHEN status = 'Under Review' THEN 1 ELSE 0 END) as under_review,
    SUM(CASE WHEN status = 'For Revision' THEN 1 ELSE 0 END) as for_revision,
    SUM(CASE WHEN status = 'Approved' THEN 1 ELSE 0 END) as approved,
    SUM(CASE WHEN status = 'Rejected' THEN 1 ELSE 0 END) as rejected
    FROM applications";
$stats = $conn->query($stats_query)->fetch_assoc();

// Get recent applications
$recent_apps_query = "SELECT a.*, u.fullname FROM applications a 
                      JOIN users u ON a.user_id = u.id 
                      ORDER BY a.created_at DESC LIMIT 10";
$recent_apps = $conn->query($recent_apps_query);

// Get applications by IP type
$ip_type_query = "SELECT ip_type, COUNT(*) as count FROM applications GROUP BY ip_type";
$ip_types = $conn->query($ip_type_query);

// Get monthly statistics
$monthly_query = "SELECT 
    DATE_FORMAT(created_at, '%Y-%m') as month,
    COUNT(*) as count
    FROM applications 
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
    GROUP BY DATE_FORMAT(created_at, '%Y-%m')
    ORDER BY month DESC";
$monthly_stats = $conn->query($monthly_query);

$page_title = 'Admin Dashboard - CHMSU IP System';
include '../includes/header.php';
?>

<div class="container mt-4">
    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="bg-chmsu text-white p-4 rounded">
                <h2 class="mb-1">Admin Dashboard</h2>
                <p class="mb-0 opacity-75">Manage IP applications and system overview</p>
            </div>
        </div>
    </div>
    
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-lg-2 col-md-4 col-6 mb-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="stat-number"><?php echo $stats['total_applications']; ?></p>
                        <p class="stat-label">Total Applications</p>
                    </div>
                    <i class="fas fa-file-alt fa-2x text-chmsu"></i>
                </div>
            </div>
        </div>
        
        <div class="col-lg-2 col-md-4 col-6 mb-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="stat-number"><?php echo $stats['total_users']; ?></p>
                        <p class="stat-label">Total Users</p>
                    </div>
                    <i class="fas fa-users fa-2x text-chmsu"></i>
                </div>
            </div>
        </div>
        
        <div class="col-lg-2 col-md-4 col-6 mb-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="stat-number"><?php echo $stats['submitted']; ?></p>
                        <p class="stat-label">New Submissions</p>
                    </div>
                    <i class="fas fa-inbox fa-2x text-primary"></i>
                </div>
            </div>
        </div>
        
        <div class="col-lg-2 col-md-4 col-6 mb-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="stat-number"><?php echo $stats['under_review']; ?></p>
                        <p class="stat-label">Under Review</p>
                    </div>
                    <i class="fas fa-clock fa-2x text-warning"></i>
                </div>
            </div>
        </div>
        
        <div class="col-lg-2 col-md-4 col-6 mb-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="stat-number"><?php echo $stats['approved']; ?></p>
                        <p class="stat-label">Approved</p>
                    </div>
                    <i class="fas fa-check-circle fa-2x text-success"></i>
                </div>
            </div>
        </div>
        
        <div class="col-lg-2 col-md-4 col-6 mb-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="stat-number"><?php echo $stats['rejected']; ?></p>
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
                        <div class="col-md-3 mb-3">
                            <a href="view_applications.php" class="btn btn-chmsu w-100">
                                <i class="fas fa-list me-2"></i>All Applications
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="view_applications.php?status=Submitted" class="btn btn-warning w-100">
                                <i class="fas fa-inbox me-2"></i>New Submissions
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="view_applications.php?status=Under Review" class="btn btn-info w-100">
                                <i class="fas fa-clock me-2"></i>Under Review
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="#" class="btn btn-outline-secondary w-100">
                                <i class="fas fa-chart-bar me-2"></i>Reports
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
                    <a href="view_applications.php" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Title</th>
                                    <th>Applicant</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($recent_apps->num_rows > 0): ?>
                                    <?php while ($app = $recent_apps->fetch_assoc()): ?>
                                        <tr>
                                            <td>#<?php echo str_pad($app['id'], 4, '0', STR_PAD_LEFT); ?></td>
                                            <td>
                                                <div class="text-truncate" style="max-width: 200px;">
                                                    <?php echo htmlspecialchars($app['title']); ?>
                                                </div>
                                            </td>
                                            <td><?php echo htmlspecialchars($app['fullname']); ?></td>
                                            <td><span class="badge bg-info text-white"><?php echo $app['ip_type']; ?></span></td>
                                            <td><span class="badge <?php echo getStatusClass($app['status']); ?>"><?php echo $app['status']; ?></span></td>
                                            <td><?php echo formatDate($app['created_at'], 'M d'); ?></td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="../view_application.php?id=<?php echo $app['id']; ?>" class="btn btn-outline-primary" title="View">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="update_status.php?id=<?php echo $app['id']; ?>" class="btn btn-outline-warning" title="Update Status">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">
                                            <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                            No applications found
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Statistics & Charts -->
        <div class="col-lg-4">
            <!-- IP Type Distribution -->
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Applications by Type</h6>
                </div>
                <div class="card-body">
                    <?php if ($ip_types->num_rows > 0): ?>
                        <?php while ($type = $ip_types->fetch_assoc()): ?>
                            <?php 
                            $percentage = ($type['count'] / $stats['total_applications']) * 100;
                            ?>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <small><?php echo $type['ip_type']; ?></small>
                                    <small><?php echo $type['count']; ?></small>
                                </div>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar bg-chmsu" style="width: <?php echo $percentage; ?>%"></div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="text-center text-muted py-3">
                            <i class="fas fa-chart-pie fa-2x mb-2 d-block"></i>
                            <p class="mb-0">No data available</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Monthly Statistics -->
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-chart-line me-2"></i>Monthly Submissions</h6>
                </div>
                <div class="card-body">
                    <?php if ($monthly_stats->num_rows > 0): ?>
                        <?php 
                        $monthly_data = [];
                        while ($month = $monthly_stats->fetch_assoc()) {
                            $monthly_data[] = $month;
                        }
                        $monthly_data = array_reverse($monthly_data); // Show oldest first
                        ?>
                        
                        <?php foreach (array_slice($monthly_data, -6) as $month): ?>
                            <?php 
                            $month_name = date('M Y', strtotime($month['month'] . '-01'));
                            $max_count = max(array_column($monthly_data, 'count'));
                            $percentage = ($month['count'] / max($max_count, 1)) * 100;
                            ?>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <small><?php echo $month_name; ?></small>
                                    <small><?php echo $month['count']; ?> applications</small>
                                </div>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar bg-chmsu-orange" style="width: <?php echo $percentage; ?>%"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center text-muted py-3">
                            <i class="fas fa-chart-line fa-2x mb-2 d-block"></i>
                            <p class="mb-0">No data available</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Pending Actions Alert -->
    <?php if ($stats['submitted'] > 0 || $stats['for_revision'] > 0): ?>
        <div class="row mt-4">
            <div class="col-12">
                <div class="alert alert-warning d-flex align-items-center">
                    <i class="fas fa-exclamation-triangle fa-2x me-3"></i>
                    <div>
                        <h6 class="mb-1">Pending Actions Required</h6>
                        <p class="mb-0">
                            <?php if ($stats['submitted'] > 0): ?>
                                <strong><?php echo $stats['submitted']; ?></strong> new applications waiting for review.
                            <?php endif; ?>
                            <?php if ($stats['for_revision'] > 0): ?>
                                <strong><?php echo $stats['for_revision']; ?></strong> applications need revision review.
                            <?php endif; ?>
                        </p>
                    </div>
                    <div class="ms-auto">
                        <a href="view_applications.php?status=Submitted" class="btn btn-warning me-2">Review Now</a>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php
$conn->close();
include '../includes/footer.php';
?>
