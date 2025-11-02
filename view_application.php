<?php
require_once 'config.php';
requireLogin();

$application_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user_id = $_SESSION['user_id'];

if (!$application_id) {
    header('Location: dashboard.php');
    exit;
}

$conn = getConnection();

// Get application details (ensure user owns this application or is admin)
$query = "SELECT a.*, u.fullname FROM applications a 
          JOIN users u ON a.user_id = u.id 
          WHERE a.id = ? AND (a.user_id = ? OR ? = 1)";
$is_admin = isAdmin() ? 1 : 0;
$stmt = $conn->prepare($query);
$stmt->bind_param("iii", $application_id, $user_id, $is_admin);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header('Location: dashboard.php');
    exit;
}

$application = $result->fetch_assoc();

// Get activity log for this application
$activity_query = "SELECT al.*, u.fullname FROM activity_log al 
                   JOIN users u ON al.user_id = u.id 
                   WHERE al.application_id = ? 
                   ORDER BY al.timestamp DESC";
$stmt = $conn->prepare($activity_query);
$stmt->bind_param("i", $application_id);
$stmt->execute();
$activities = $stmt->get_result();

$page_title = 'Application Details - CHMSU IP System';
include 'includes/header.php';
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-lg-8">
            <!-- Application Details -->
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-file-alt me-2"></i>Application Details
                    </h5>
                    <span class="badge <?php echo getStatusClass($application['status']); ?> fs-6">
                        <?php echo $application['status']; ?>
                    </span>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-sm-3 fw-bold">Application Number:</div>
                        <div class="col-sm-9">
                            <?php if (isset($application['application_number']) && !empty($application['application_number'])): ?>
                                <?php echo htmlspecialchars($application['application_number']); ?>
                            <?php else: ?>
                                #<?php echo str_pad($application['id'], 6, '0', STR_PAD_LEFT); ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-sm-3 fw-bold">Title:</div>
                        <div class="col-sm-9"><?php echo htmlspecialchars($application['title']); ?></div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-sm-3 fw-bold">IP Type:</div>
                        <div class="col-sm-9">
                            <span class="badge badge-info"><?php echo $application['ip_type']; ?></span>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-sm-3 fw-bold">Applicant:</div>
                        <div class="col-sm-9"><?php echo htmlspecialchars($application['fullname']); ?></div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-sm-3 fw-bold">Submitted:</div>
                        <div class="col-sm-9">
                            <?php echo formatDateTime($application['created_at']); ?>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-sm-3 fw-bold">Last Updated:</div>
                        <div class="col-sm-9">
                            <?php echo formatDateTime($application['updated_at']); ?>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-sm-3 fw-bold">Description:</div>
                        <div class="col-sm-9">
                            <div class="bg-light p-3 rounded">
                                <?php echo nl2br(htmlspecialchars($application['description'])); ?>
                            </div>
                        </div>
                    </div>
                    
                    <?php if ($application['file_path']): ?>
                        <div class="row mb-3">
                            <div class="col-sm-3 fw-bold">Document:</div>
                            <div class="col-sm-9">
                                <a href="<?php echo $application['file_path']; ?>" target="_blank" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-download me-2"></i>Download Document
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($application['remarks']): ?>
                        <div class="row mb-3">
                            <div class="col-sm-3 fw-bold">Remarks:</div>
                            <div class="col-sm-9">
                                <div class="alert alert-info">
                                    <i class="fas fa-comment me-2"></i>
                                    <?php echo nl2br(htmlspecialchars($application['remarks'])); ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Status Progress -->
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-tasks me-2"></i>Application Progress</h6>
                </div>
                <div class="card-body">
                    <div class="progress-timeline">
                        <?php
                        $statuses = ['Submitted', 'Under Review', 'For Revision', 'Approved'];
                        $current_status = $application['status'];
                        $current_index = array_search($current_status, $statuses);
                        
                        if ($current_status === 'Rejected') {
                            $current_index = 1; // Show as stopped at Under Review
                        }
                        ?>
                        
                        <div class="d-flex justify-content-between position-relative mb-3">
                            <div class="progress-line position-absolute top-50 start-0 w-100" style="height: 2px; background-color: #e9ecef; z-index: 1;"></div>
                            
                            <?php foreach ($statuses as $index => $status): ?>
                                <?php if ($status === 'For Revision' && $current_status !== 'For Revision') continue; ?>
                                
                                <div class="progress-step text-center position-relative" style="z-index: 2;">
                                    <div class="step-circle rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center <?php echo $index <= $current_index ? 'bg-success text-white' : 'bg-light text-muted'; ?>" style="width: 40px; height: 40px;">
                                        <?php if ($index <= $current_index): ?>
                                            <i class="fas fa-check"></i>
                                        <?php else: ?>
                                            <?php echo $index + 1; ?>
                                        <?php endif; ?>
                                    </div>
                                    <small class="<?php echo $index <= $current_index ? 'text-success fw-bold' : 'text-muted'; ?>">
                                        <?php echo $status; ?>
                                    </small>
                                </div>
                            <?php endforeach; ?>
                            
                            <?php if ($current_status === 'Rejected'): ?>
                                <div class="progress-step text-center position-relative" style="z-index: 2;">
                                    <div class="step-circle rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center bg-danger text-white" style="width: 40px; height: 40px;">
                                        <i class="fas fa-times"></i>
                                    </div>
                                    <small class="text-danger fw-bold">Rejected</small>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="text-center">
                            <p class="text-muted mb-0">Current Status: <strong class="text-<?php echo $current_status === 'Approved' ? 'success' : ($current_status === 'Rejected' ? 'danger' : 'warning'); ?>"><?php echo $current_status; ?></strong></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Activity Timeline -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-history me-2"></i>Activity Timeline</h6>
                </div>
                <div class="card-body p-0">
                    <?php if ($activities->num_rows > 0): ?>
                        <div class="timeline">
                            <?php while ($activity = $activities->fetch_assoc()): ?>
                                <div class="timeline-item p-3 border-bottom">
                                    <div class="d-flex">
                                        <div class="flex-shrink-0">
                                            <div class="timeline-marker bg-chmsu rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 30px; height: 30px;">
                                                <i class="fas fa-dot-circle fa-sm"></i>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h6 class="mb-1 small"><?php echo htmlspecialchars($activity['action']); ?></h6>
                                            <p class="mb-1 small text-muted">by <?php echo htmlspecialchars($activity['fullname']); ?></p>
                                            <?php if ($activity['remarks']): ?>
                                                <p class="mb-1 small"><?php echo htmlspecialchars($activity['remarks']); ?></p>
                                            <?php endif; ?>
                                            <small class="text-muted">
                                                <i class="fas fa-clock me-1"></i>
                                                <?php echo formatDateTime($activity['timestamp'], 'M d, Y g:i A'); ?>
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    <?php else: ?>
                        <div class="p-3 text-center text-muted">
                            <i class="fas fa-history fa-2x mb-2"></i>
                            <p class="mb-0">No activity recorded yet.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="card mt-3">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-tools me-2"></i>Actions</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="dashboard.php" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                        </a>
                        
                        <?php if ($application['status'] === 'For Revision'): ?>
                            <a href="submit_application.php?edit=<?php echo $application_id; ?>" class="btn btn-warning">
                                <i class="fas fa-edit me-2"></i>Submit Revision
                            </a>
                        <?php endif; ?>
                        
                        <button class="btn btn-outline-info" onclick="window.print()">
                            <i class="fas fa-print me-2"></i>Print Details
                        </button>
                        
                        <?php if ($application['status'] === 'Approved'): ?>
                            <a href="#" class="btn btn-success">
                                <i class="fas fa-certificate me-2"></i>Download Certificate
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.progress-timeline .progress-line {
    top: 20px !important;
}

.timeline-marker {
    position: relative;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 15px;
    top: 0;
    bottom: 0;
    width: 2px;
    background-color: var(--chmsu-light-green);
}

.timeline-item {
    position: relative;
}

@media print {
    .card:not(:first-child) {
        page-break-before: always;
    }
    
    .btn, nav, footer {
        display: none !important;
    }
}
</style>

<?php
$stmt->close();
$conn->close();
include 'includes/footer.php';
?>
