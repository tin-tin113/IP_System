<?php
require_once 'config.php';
requireLogin();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title']);
    $description = sanitize($_POST['description']);
    $ip_type = sanitize($_POST['ip_type']);
    $user_id = $_SESSION['user_id'];
    
    // Validation
    if (empty($title) || empty($description) || empty($ip_type)) {
        $error = 'All fields are required.';
    } else {
        $file_path = null;
        
        // Handle file upload
        if (isset($_FILES['document']) && $_FILES['document']['error'] === UPLOAD_ERR_OK) {
            $file_path = uploadFile($_FILES['document']);
            if (!$file_path) {
                $error = 'File upload failed. Please ensure file is PDF, DOCX, JPG, or PNG and less than 10MB.';
            }
        }
        
        if (!$error) {
            $conn = getConnection();
            
            // Generate unique application number
            $application_number = 'APP-' . date('Y') . '-' . str_pad(rand(100000, 999999), 6, '0', STR_PAD_LEFT);
            
            $stmt = $conn->prepare("INSERT INTO applications (user_id, title, description, ip_type, file_path, status, application_number) VALUES (?, ?, ?, ?, ?, 'Submitted', ?)");
            $stmt->bind_param("isssss", $user_id, $title, $description, $ip_type, $file_path, $application_number);
            
            if ($stmt->execute()) {
                $application_id = $conn->insert_id;
                
                // Add activity log
                addActivityLog($application_id, $user_id, 'Application Submitted', 'New application submitted for review');
                
                // Create notification
                createNotification($user_id, $application_id, 'Application Submitted', 'Your application "' . $title . '" has been submitted successfully and is now under review.');
                
                $success = 'Application submitted successfully! You will be notified of any status updates.';
                
                // Clear form data
                $_POST = array();
            } else {
                $error = 'Failed to submit application. Please try again.';
            }
            
            $stmt->close();
            $conn->close();
        }
    }
}

$page_title = 'Submit Application - CHMSU IP System';
include 'includes/header.php';
?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">
                        <i class="fas fa-plus-circle me-2"></i>Submit New IP Application
                    </h4>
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
                        <div class="text-center">
                            <a href="dashboard.php" class="btn btn-chmsu">Back to Dashboard</a>
                        </div>
                    <?php else: ?>
                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="title" class="form-label">
                                    <i class="fas fa-heading me-2"></i>Title of Work *
                                </label>
                                <input type="text" class="form-control" id="title" name="title" 
                                       value="<?php echo isset($_POST['title']) ? htmlspecialchars($_POST['title']) : ''; ?>" 
                                       placeholder="Enter the title of your intellectual property" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="ip_type" class="form-label">
                                    <i class="fas fa-tag me-2"></i>IP Type *
                                </label>
                                <select class="form-select" id="ip_type" name="ip_type" required>
                                    <option value="">Select IP Type</option>
                                    <option value="Copyright" <?php echo (isset($_POST['ip_type']) && $_POST['ip_type'] === 'Copyright') ? 'selected' : ''; ?>>Copyright</option>
                                    <option value="Industrial Design" <?php echo (isset($_POST['ip_type']) && $_POST['ip_type'] === 'Industrial Design') ? 'selected' : ''; ?>>Industrial Design</option>
                                    <option value="Patent/Utility Model" <?php echo (isset($_POST['ip_type']) && $_POST['ip_type'] === 'Patent/Utility Model') ? 'selected' : ''; ?>>Patent/Utility Model</option>
                                    <option value="Trademark" <?php echo (isset($_POST['ip_type']) && $_POST['ip_type'] === 'Trademark') ? 'selected' : ''; ?>>Trademark</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="description" class="form-label">
                                    <i class="fas fa-align-left me-2"></i>Description *
                                </label>
                                <textarea class="form-control" id="description" name="description" rows="5" 
                                          placeholder="Provide a detailed description of your intellectual property" required><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
                                <div class="form-text">Minimum 50 characters required.</div>
                            </div>
                            
                            <div class="mb-4">
                                <label for="document" class="form-label">
                                    <i class="fas fa-file-upload me-2"></i>Supporting Document
                                </label>
                                <div class="file-upload" id="fileUpload">
                                    <input type="file" class="form-control" id="document" name="document" 
                                           accept=".pdf,.docx,.jpg,.jpeg,.png" style="display: none;">
                                    <div class="upload-content">
                                        <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                                        <p class="mb-2">Click to upload or drag and drop</p>
                                        <p class="text-muted small mb-0">PDF, DOCX, JPG, PNG (Max: 10MB)</p>
                                    </div>
                                    <div class="selected-file" style="display: none;">
                                        <i class="fas fa-file me-2"></i>
                                        <span class="file-name"></span>
                                        <button type="button" class="btn btn-sm btn-outline-danger ms-2" id="removeFile">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <div class="bg-light p-3 rounded">
                                    <h6><i class="fas fa-info-circle me-2"></i>Application Process:</h6>
                                    <ol class="mb-0 small">
                                        <li>Submit your application with all required information</li>
                                        <li>Our team will review your submission (typically 3-5 business days)</li>
                                        <li>You may be asked to provide additional information or make revisions</li>
                                        <li>Once approved, you'll receive your IP registration certificate</li>
                                    </ol>
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-between">
                                <a href="dashboard.php" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>Cancel
                                </a>
                                <button type="submit" class="btn btn-chmsu">
                                    <i class="fas fa-paper-plane me-2"></i>Submit Application
                                </button>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const fileUpload = document.getElementById('fileUpload');
    const fileInput = document.getElementById('document');
    const uploadContent = fileUpload.querySelector('.upload-content');
    const selectedFile = fileUpload.querySelector('.selected-file');
    const fileName = fileUpload.querySelector('.file-name');
    const removeFileBtn = document.getElementById('removeFile');
    
    // Click to upload
    fileUpload.addEventListener('click', function() {
        fileInput.click();
    });
    
    // File selection
    fileInput.addEventListener('change', function() {
        if (this.files.length > 0) {
            const file = this.files[0];
            fileName.textContent = file.name;
            uploadContent.style.display = 'none';
            selectedFile.style.display = 'flex';
            selectedFile.style.alignItems = 'center';
            fileUpload.classList.add('selected');
        }
    });
    
    // Remove file
    removeFileBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        fileInput.value = '';
        uploadContent.style.display = 'block';
        selectedFile.style.display = 'none';
        fileUpload.classList.remove('selected');
    });
    
    // Drag and drop
    fileUpload.addEventListener('dragover', function(e) {
        e.preventDefault();
        this.classList.add('dragover');
    });
    
    fileUpload.addEventListener('dragleave', function(e) {
        e.preventDefault();
        this.classList.remove('dragover');
    });
    
    fileUpload.addEventListener('drop', function(e) {
        e.preventDefault();
        this.classList.remove('dragover');
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            fileInput.files = files;
            fileInput.dispatchEvent(new Event('change'));
        }
    });
    
    // Form validation
    const form = document.querySelector('form');
    const description = document.getElementById('description');
    
    description.addEventListener('input', function() {
        if (this.value.length < 50) {
            this.classList.add('is-invalid');
        } else {
            this.classList.remove('is-invalid');
            this.classList.add('is-valid');
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?>
