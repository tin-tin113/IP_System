<?php
require_once '../config.php';
requireAdmin();

$application_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$application_id) {
    header('Location: view_applications.php');
    exit;
}

$conn = getConnection();

// Get application details
$query = "SELECT a.*, u.fullname, u.email FROM applications a 
          JOIN users u ON a.user_id = u.id 
          WHERE a.id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $application_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header('Location: view_applications.php');
    exit;
}

$application = $result->fetch_assoc();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_status = sanitize($_POST['status']);
    $remarks = sanitize($_POST['remarks']);
    $admin_id = $_SESSION['user_id'];
    
    if (empty($new_status)) {
        $error = 'Status is required.';
    } else {
        // Check if status is actually changing
        $current_status = $application['status'];
        $status_changed = ($current_status !== $new_status);
        
        // Update application status
        $update_query = "UPDATE applications SET status = ?, remarks = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?";
        $stmt = $conn->prepare($update_query);
        $stmt->bind_param("ssi", $new_status, $remarks, $application_id);
        
        if ($stmt->execute()) {
            // Only add activity log and notification if status actually changed
            if ($status_changed) {
                // Add activity log
                $action = "Status changed from '$current_status' to '$new_status'";
                addActivityLog($application_id, $admin_id, $action, $remarks);
                
                // Create notification for user
                $notification_title = "Application Status Updated";
                $notification_message = "Your application '{$application['title']}' status has been changed from '$current_status' to '$new_status'";
                if ($remarks) {
                    $notification_message .= "\n\nRemarks: $remarks";
                }
                createNotification($application['user_id'], $application_id, $notification_title, $notification_message);
            } else {
                // Status didn't change, just update remarks if provided
                if ($remarks && $remarks !== $application['remarks']) {
                    $action = "Remarks updated";
                    addActivityLog($application_id, $admin_id, $action, $remarks);
                }
            }
            
            $success = $status_changed ? 'Application status updated successfully!' : 'Application remarks updated successfully!';
            
            // Update local application data
            $application['status'] = $new_status;
            $application['remarks'] = $remarks;
        } else {
            $error = 'Failed to update status. Please try again.';
        }
    }
}

// Get activity log
$activity_query = "SELECT al.*, u.fullname FROM activity_log al 
                   JOIN users u ON al.user_id = u.id 
                   WHERE al.application_id = ? 
                   ORDER BY al.timestamp DESC LIMIT 10";
$stmt = $conn->prepare($activity_query);
$stmt->bind_param("i", $application_id);
$stmt->execute();
$activities = $stmt->get_result();

$page_title = 'Update Status - CHMSU IP System';
include '../includes/header.php';
?>

<div class="container mt-4">
    <div class="row">
        <!-- Application Summary -->
        <div class="col-lg-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-file-alt me-2"></i>Application Summary</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted">Application Number</small>
                        <div class="fw-bold">
                            <?php if (isset($application['application_number']) && !empty($application['application_number'])): ?>
                                <?php echo htmlspecialchars($application['application_number']); ?>
                            <?php else: ?>
                                #<?php echo str_pad($application['id'], 6, '0', STR_PAD_LEFT); ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <small class="text-muted">Title</small>
                        <div class="fw-bold"><?php echo htmlspecialchars($application['title']); ?></div>
                    </div>
                    
                    <div class="mb-3">
                        <small class="text-muted">Applicant</small>
                        <div><?php echo htmlspecialchars($application['fullname']); ?></div>
                    </div>
                    
                    <div class="mb-3">
                        <small class="text-muted">IP Type</small>
                        <div><span class="badge badge-info"><?php echo $application['ip_type']; ?></span></div>
                    </div>
                    
                    <div class="mb-3">
                        <small class="text-muted">Current Status</small>
                        <div><span class="badge <?php echo getStatusClass($application['status']); ?>"><?php echo $application['status']; ?></span></div>
                    </div>
                    
                    <div class="mb-3">
                        <small class="text-muted">Submitted</small>
                        <div>
                            <?php echo formatDateTime($application['created_at']); ?>
                        </div>
                    </div>
                    
                    <?php if ($application['file_path']): ?>
                        <div class="mb-3">
                            <small class="text-muted">Document</small>
                            <div>
                                <a href="../<?php echo $application['file_path']; ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-download me-2"></i>Download
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <div class="d-grid gap-2 mt-4">
                        <a href="../view_application.php?id=<?php echo $application_id; ?>" class="btn btn-outline-info btn-sm">
                            <i class="fas fa-eye me-2"></i>Full Details
                        </a>
                        <a href="view_applications.php" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-arrow-left me-2"></i>Back to List
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Update Status Form -->
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Update Application Status</h5>
                </div>
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label for="status" class="form-label">
                                <i class="fas fa-flag me-2"></i>New Status *
                            </label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="">Select Status</option>
                                <option value="Submitted" <?php echo $application['status'] === 'Submitted' ? 'selected' : ''; ?>>Submitted</option>
                                <option value="Under Review" <?php echo $application['status'] === 'Under Review' ? 'selected' : ''; ?>>Under Review</option>
                                <option value="For Revision" <?php echo $application['status'] === 'For Revision' ? 'selected' : ''; ?>>For Revision</option>
                                <option value="Approved" <?php echo $application['status'] === 'Approved' ? 'selected' : ''; ?>>Approved</option>
                                <option value="Rejected" <?php echo $application['status'] === 'Rejected' ? 'selected' : ''; ?>>Rejected</option>
                            </select>
                        </div>
                        
                        <div class="mb-4">
                            <label for="remarks" class="form-label">
                                <i class="fas fa-comment me-2"></i>Remarks/Comments
                            </label>
                            <textarea class="form-control" id="remarks" name="remarks" rows="4" 
                                      placeholder="Add any comments or feedback for the applicant..."><?php echo htmlspecialchars($application['remarks'] ?? ''); ?></textarea>
                            <div class="form-text">
                                These remarks will be visible to the applicant and included in the notification.
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <div class="bg-light p-3 rounded">
                                <h6><i class="fas fa-info-circle me-2"></i>Status Guidelines:</h6>
                                <ul class="mb-0 small">
                                    <li><strong>Under Review:</strong> Application is being evaluated by the IP office</li>
                                    <li><strong>For Revision:</strong> Application needs changes or additional information</li>
                                    <li><strong>Approved:</strong> Application meets all requirements and is granted</li>
                                    <li><strong>Rejected:</strong> Application does not meet requirements and is denied</li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <a href="view_applications.php" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-2"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-chmsu">
                                <i class="fas fa-save me-2"></i>Update Status
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Application Description -->
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-align-left me-2"></i>Application Description</h6>
                </div>
                <div class="card-body">
                    <div class="bg-light p-3 rounded">
                        <?php echo nl2br(htmlspecialchars($application['description'])); ?>
                    </div>
                </div>
            </div>
            
            <!-- Activity Log -->
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-history me-2"></i>Activity History</h6>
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
                                            <h6 class="mb-1"><?php echo htmlspecialchars($activity['action']); ?></h6>
                                            <p class="mb-1 text-muted small">by <?php echo htmlspecialchars($activity['fullname']); ?></p>
                                            <?php if ($activity['remarks']): ?>
                                                <div class="bg-light p-2 rounded mb-2 small">
                                                    <i class="fas fa-comment me-1"></i>
                                                    <?php echo nl2br(htmlspecialchars($activity['remarks'])); ?>
                                                </div>
                                            <?php endif; ?>
                                            <small class="text-muted">
                                                <i class="fas fa-clock me-1"></i>
                                                <?php echo formatDateTime($activity['timestamp']); ?>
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
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const statusSelect = document.getElementById('status');
    const remarksTextarea = document.getElementById('remarks');
    
    statusSelect.addEventListener('change', function() {
        const status = this.value;
        let placeholder = 'Add any comments or feedback for the applicant...';
        
        switch(status) {
            case 'Under Review':
                placeholder = 'Application is now under review. Estimated processing time: 3-5 business days.';
                break;
            case 'For Revision':
                placeholder = 'Please specify what needs to be revised or what additional information is required...';
                break;
            case 'Approved':
                placeholder = 'Congratulations! Your application has been approved. Your IP registration certificate will be processed.';
                break;
            case 'Rejected':
                placeholder = 'Please provide detailed reasons for rejection and guidance for resubmission if applicable...';
                break;
        }
        
        remarksTextarea.placeholder = placeholder;
        
        // Auto-focus on remarks for statuses that typically need explanation
        if (status === 'For Revision' || status === 'Rejected') {
            setTimeout(() => remarksTextarea.focus(), 100);
        }
    });
});
</script>

<style>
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

.timeline-marker {
    position: relative;
    z-index: 2;
    background-color: white !important;
}
</style>

<?php
$conn->close();
include '../includes/footer.php';
?>
