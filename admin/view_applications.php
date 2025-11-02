<?php
require_once '../config.php';
requireAdmin();

$conn = getConnection();

// Filter parameters
$status_filter = isset($_GET['status']) ? sanitize($_GET['status']) : '';
$ip_type_filter = isset($_GET['ip_type']) ? sanitize($_GET['ip_type']) : '';
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

// Build query
$where_conditions = [];
$params = [];
$param_types = '';

if ($status_filter) {
    $where_conditions[] = "a.status = ?";
    $params[] = $status_filter;
    $param_types .= 's';
}

if ($ip_type_filter) {
    $where_conditions[] = "a.ip_type = ?";
    $params[] = $ip_type_filter;
    $param_types .= 's';
}

if ($search) {
    $where_conditions[] = "(a.title LIKE ? OR u.fullname LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $param_types .= 'ss';
}

$where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 20;
$offset = ($page - 1) * $per_page;

// Count total records
$count_query = "SELECT COUNT(*) as total FROM applications a JOIN users u ON a.user_id = u.id $where_clause";
if (!empty($params)) {
    $count_stmt = $conn->prepare($count_query);
    if (!empty($param_types)) {
        $count_stmt->bind_param($param_types, ...$params);
    }
    $count_stmt->execute();
    $total_records = $count_stmt->get_result()->fetch_assoc()['total'];
} else {
    $total_records = $conn->query($count_query)->fetch_assoc()['total'];
}

$total_pages = ceil($total_records / $per_page);

// Fetch applications
$query = "SELECT a.*, u.fullname FROM applications a 
          JOIN users u ON a.user_id = u.id 
          $where_clause 
          ORDER BY a.created_at DESC 
          LIMIT $per_page OFFSET $offset";

if (!empty($params)) {
    $stmt = $conn->prepare($query);
    if (!empty($param_types)) {
        $stmt->bind_param($param_types, ...$params);
    }
    $stmt->execute();
    $applications = $stmt->get_result();
} else {
    $applications = $conn->query($query);
}

// Get filter options
$statuses = ['Submitted', 'Under Review', 'For Revision', 'Approved', 'Rejected'];
$ip_types = ['Copyright', 'Industrial Design', 'Patent/Utility Model', 'Trademark'];

$page_title = 'View Applications - CHMSU IP System';
include '../includes/header.php';
?>

<div class="container mt-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="text-chmsu mb-0">All Applications</h2>
            <p class="text-muted">Total: <?php echo $total_records; ?> applications</p>
        </div>
        <a href="dashboard.php" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
        </a>
    </div>
    
    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">All Statuses</option>
                        <?php foreach ($statuses as $status): ?>
                            <option value="<?php echo $status; ?>" <?php echo $status_filter === $status ? 'selected' : ''; ?>>
                                <?php echo $status; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">IP Type</label>
                    <select name="ip_type" class="form-select">
                        <option value="">All Types</option>
                        <?php foreach ($ip_types as $type): ?>
                            <option value="<?php echo $type; ?>" <?php echo $ip_type_filter === $type ? 'selected' : ''; ?>>
                                <?php echo $type; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="col-md-4">
                    <label class="form-label">Search</label>
                    <input type="text" name="search" class="form-control" placeholder="Search by title or applicant..." value="<?php echo htmlspecialchars($search); ?>">
                </div>
                
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-chmsu">
                            <i class="fas fa-search me-2"></i>Filter
                        </button>
                    </div>
                </div>
            </form>
            
            <?php if ($status_filter || $ip_type_filter || $search): ?>
                <div class="mt-3">
                    <a href="view_applications.php" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-times me-2"></i>Clear Filters
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Applications Table -->
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Applicant</th>
                            <th>IP Type</th>
                            <th>Status</th>
                            <th>Submitted</th>
                            <th>Last Updated</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($applications->num_rows > 0): ?>
                            <?php while ($app = $applications->fetch_assoc()): ?>
                                <tr>
                                    <td>#<?php echo str_pad($app['id'], 6, '0', STR_PAD_LEFT); ?></td>
                                    <td>
                                        <div class="text-truncate" style="max-width: 250px;" title="<?php echo htmlspecialchars($app['title']); ?>">
                                            <strong><?php echo htmlspecialchars($app['title']); ?></strong>
                                        </div>
                                        <small class="text-muted">
                                            <?php echo htmlspecialchars(substr($app['description'], 0, 60)) . '...'; ?>
                                        </small>
                                    </td>
                                    <td><?php echo htmlspecialchars($app['fullname']); ?></td>
                                    <td>
                                        <span class="badge badge-info"><?php echo $app['ip_type']; ?></span>
                                    </td>
                                    <td>
                                        <span class="badge <?php echo getStatusClass($app['status']); ?>">
                                            <?php echo $app['status']; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <small>
                                            <?php echo formatDate($app['created_at'], 'M d, Y') . '<br><span class="text-muted">' . formatDate($app['created_at'], 'g:i A') . '</span>'; ?>
                                        </small>
                                    </td>
                                    <td>
                                        <small>
                                            <?php echo formatDate($app['updated_at'], 'M d, Y') . '<br><span class="text-muted">' . formatDate($app['updated_at'], 'g:i A') . '</span>'; ?>
                                        </small>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="../view_application.php?id=<?php echo $app['id']; ?>" 
                                               class="btn btn-outline-primary" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="update_status.php?id=<?php echo $app['id']; ?>" 
                                               class="btn btn-outline-warning" title="Update Status">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <?php if ($app['file_path']): ?>
                                                <a href="../<?php echo $app['file_path']; ?>" target="_blank" 
                                                   class="btn btn-outline-info" title="Download Document">
                                                    <i class="fas fa-download"></i>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="fas fa-search fa-3x text-muted mb-3 d-block"></i>
                                    <h5 class="text-muted">No applications found</h5>
                                    <p class="text-muted mb-0">
                                        <?php if ($status_filter || $ip_type_filter || $search): ?>
                                            Try adjusting your filters or search terms.
                                        <?php else: ?>
                                            No applications have been submitted yet.
                                        <?php endif; ?>
                                    </p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
            <div class="card-footer">
                <nav aria-label="Applications pagination">
                    <ul class="pagination justify-content-center mb-0">
                        <?php
                        $query_params = $_GET;
                        ?>
                        
                        <!-- Previous Page -->
                        <?php if ($page > 1): ?>
                            <?php
                            $query_params['page'] = $page - 1;
                            $prev_url = 'view_applications.php?' . http_build_query($query_params);
                            ?>
                            <li class="page-item">
                                <a class="page-link" href="<?php echo $prev_url; ?>">
                                    <i class="fas fa-chevron-left"></i> Previous
                                </a>
                            </li>
                        <?php endif; ?>
                        
                        <!-- Page Numbers -->
                        <?php
                        $start_page = max(1, $page - 2);
                        $end_page = min($total_pages, $page + 2);
                        
                        for ($i = $start_page; $i <= $end_page; $i++):
                            $query_params['page'] = $i;
                            $page_url = 'view_applications.php?' . http_build_query($query_params);
                        ?>
                            <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                                <a class="page-link" href="<?php echo $page_url; ?>"><?php echo $i; ?></a>
                            </li>
                        <?php endfor; ?>
                        
                        <!-- Next Page -->
                        <?php if ($page < $total_pages): ?>
                            <?php
                            $query_params['page'] = $page + 1;
                            $next_url = 'view_applications.php?' . http_build_query($query_params);
                            ?>
                            <li class="page-item">
                                <a class="page-link" href="<?php echo $next_url; ?>">
                                    Next <i class="fas fa-chevron-right"></i>
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
                
                <div class="text-center mt-2">
                    <small class="text-muted">
                        Showing <?php echo (($page - 1) * $per_page) + 1; ?> to 
                        <?php echo min($page * $per_page, $total_records); ?> of 
                        <?php echo $total_records; ?> applications
                    </small>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
$conn->close();
include '../includes/footer.php';
?>
