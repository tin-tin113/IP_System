<?php
// Database Configuration for CHMSU IP System
session_start();

// Set timezone
date_default_timezone_set('Asia/Manila');

// Database connection settings
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'chmsu_ip_system');

// Create database connection
function getConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    return $conn;
}

// Helper functions
function sanitize($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header('Location: dashboard.php');
        exit;
    }
}

// File upload configuration
define('UPLOAD_DIR', 'uploads/');
define('ALLOWED_EXTENSIONS', ['pdf', 'docx', 'jpg', 'jpeg', 'png']);
define('MAX_FILE_SIZE', 10 * 1024 * 1024); // 10MB

function createNotification($user_id, $application_id, $title, $message) {
    $conn = getConnection();
    
    // Check for duplicate notifications within the last 5 minutes
    $check_query = "SELECT id FROM notifications 
                    WHERE user_id = ? AND application_id = ? AND title = ? AND message = ? 
                    AND created_at > DATE_SUB(NOW(), INTERVAL 5 MINUTE)";
    $stmt = $conn->prepare($check_query);
    $stmt->bind_param("iiss", $user_id, $application_id, $title, $message);
    $stmt->execute();
    $result = $stmt->get_result();
    
    // Only create notification if no duplicate exists
    if ($result->num_rows === 0) {
        $insert_stmt = $conn->prepare("INSERT INTO notifications (user_id, application_id, title, message) VALUES (?, ?, ?, ?)");
        $insert_stmt->bind_param("iiss", $user_id, $application_id, $title, $message);
        $insert_stmt->execute();
        $insert_stmt->close();
    }
    
    $stmt->close();
    $conn->close();
}

function addActivityLog($application_id, $user_id, $action, $remarks = '') {
    $conn = getConnection();
    $stmt = $conn->prepare("INSERT INTO activity_log (application_id, user_id, action, remarks) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiss", $application_id, $user_id, $action, $remarks);
    $stmt->execute();
    $stmt->close();
    $conn->close();
}

function uploadFile($file) {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }
    
    $filename = $file['name'];
    $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    
    if (!in_array($extension, ALLOWED_EXTENSIONS)) {
        return false;
    }
    
    if ($file['size'] > MAX_FILE_SIZE) {
        return false;
    }
    
    $newFilename = uniqid() . '.' . $extension;
    $uploadPath = UPLOAD_DIR . $newFilename;
    
    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }
    
    if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
        return $uploadPath;
    }
    
    return false;
}

function formatDate($timestamp, $format = 'M d, Y') {
    if (empty($timestamp) || $timestamp === '0000-00-00 00:00:00') {
        return 'Date not available';
    }
    
    $parsed_timestamp = strtotime($timestamp);
    if ($parsed_timestamp === false || $parsed_timestamp <= 0) {
        return 'Date not available';
    }
    
    return date($format, $parsed_timestamp);
}

function formatDateTime($timestamp, $format = 'F d, Y \a\t g:i A') {
    if (empty($timestamp) || $timestamp === '0000-00-00 00:00:00') {
        return 'Date not available';
    }
    
    $parsed_timestamp = strtotime($timestamp);
    if ($parsed_timestamp === false || $parsed_timestamp <= 0) {
        return 'Date not available';
    }
    
    return date($format, $parsed_timestamp);
}

function getStatusClass($status) {
    switch ($status) {
        case 'Submitted':
            return 'bg-primary text-white';
        case 'Under Review':
            return 'bg-warning text-dark';
        case 'For Revision':
            return 'bg-info text-white';
        case 'Approved':
            return 'bg-success text-white';
        case 'Rejected':
            return 'bg-danger text-white';
        default:
            return 'bg-secondary text-white';
    }
}

function ensureValidTimestamp($conn, $table, $id_column, $id_value) {
    $query = "UPDATE $table SET created_at = COALESCE(NULLIF(created_at, '0000-00-00 00:00:00'), NOW()), 
              updated_at = COALESCE(NULLIF(updated_at, '0000-00-00 00:00:00'), NOW()) 
              WHERE $id_column = ? AND (created_at IS NULL OR created_at = '0000-00-00 00:00:00' OR updated_at IS NULL OR updated_at = '0000-00-00 00:00:00')";
    
    $stmt = $conn->prepare($query);
    if ($stmt) {
        $stmt->bind_param("i", $id_value);
        $stmt->execute();
        $stmt->close();
    }
}
?>
