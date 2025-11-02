<?php
require_once 'config.php';

// Redirect to dashboard if already logged in
if (isLoggedIn()) {
    if (isAdmin()) {
        header('Location: admin/dashboard.php');
    } else {
        header('Location: dashboard.php');
    }
    exit;
}

$page_title = 'Home - CHMSU IP System';
include 'includes/header.php';
?>

<div class="hero-section bg-chmsu text-white py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">
                    Intellectual Property Registration System
                </h1>
                <p class="lead mb-4">
                    Carlos Hilado Memorial State University's comprehensive platform for registering and tracking intellectual property applications.
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="register.php" class="btn btn-chmsu-orange btn-lg">
                        <i class="fas fa-user-plus me-2"></i>Get Started
                    </a>
                    <a href="login.php" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-sign-in-alt me-2"></i>Login
                    </a>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <div class="hero-image mt-4 mt-lg-0">
                    <div class="hero-logo">
                        <img src="assets/images/chmsu-logo.png" alt="Carlos Hilado Memorial State University" class="img-fluid">
                    </div>
                    <div class="mt-3">
                        <h4 class="text-white mb-2">Carlos Hilado Memorial State University</h4>
                        <p class="text-white-50 mb-0">Negros Occidental, Philippines</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container py-5">
    <!-- Features Section -->
    <div class="row mb-5">
        <div class="col-12 text-center mb-5">
            <h2 class="text-chmsu fw-bold">Our Services</h2>
            <p class="text-muted">Protect and manage your intellectual property with ease</p>
        </div>
        
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card h-100 text-center">
                <div class="card-body">
                    <div class="text-chmsu mb-3">
                        <i class="fas fa-copyright fa-3x"></i>
                    </div>
                    <h5 class="card-title">Copyright</h5>
                    <p class="card-text">Register your original works of authorship including literary, artistic, and academic works.</p>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card h-100 text-center">
                <div class="card-body">
                    <div class="text-chmsu mb-3">
                        <i class="fas fa-palette fa-3x"></i>
                    </div>
                    <h5 class="card-title">Industrial Design</h5>
                    <p class="card-text">Protect the visual design of objects that are not purely utilitarian.</p>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card h-100 text-center">
                <div class="card-body">
                    <div class="text-chmsu mb-3">
                        <i class="fas fa-lightbulb fa-3x"></i>
                    </div>
                    <h5 class="card-title">Patents</h5>
                    <p class="card-text">Register your inventions and utility models for exclusive rights and protection.</p>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card h-100 text-center">
                <div class="card-body">
                    <div class="text-chmsu mb-3">
                        <i class="fas fa-trademark fa-3x"></i>
                    </div>
                    <h5 class="card-title">Trademark</h5>
                    <p class="card-text">Protect your brand names, logos, and other identifying marks.</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Process Section -->
    <div class="row mb-5">
        <div class="col-12 text-center mb-5">
            <h2 class="text-chmsu fw-bold">Registration Process</h2>
            <p class="text-muted">Simple steps to protect your intellectual property</p>
        </div>
        
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="text-center">
                <div class="bg-chmsu text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                    <span class="fw-bold fs-4">1</span>
                </div>
                <h5>Register Account</h5>
                <p class="text-muted">Create your account and verify your email address.</p>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="text-center">
                <div class="bg-chmsu text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                    <span class="fw-bold fs-4">2</span>
                </div>
                <h5>Submit Application</h5>
                <p class="text-muted">Fill out the application form and upload required documents.</p>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="text-center">
                <div class="bg-chmsu text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                    <span class="fw-bold fs-4">3</span>
                </div>
                <h5>Review Process</h5>
                <p class="text-muted">Our team will review your application and provide feedback.</p>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="text-center">
                <div class="bg-chmsu text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                    <span class="fw-bold fs-4">4</span>
                </div>
                <h5>Get Approved</h5>
                <p class="text-muted">Receive your IP registration certificate and protection.</p>
            </div>
        </div>
    </div>
    
    <!-- Statistics Section -->
    <div class="row text-center bg-light rounded p-4">
        <div class="col-md-3 mb-3">
            <h3 class="text-chmsu fw-bold">100+</h3>
            <p class="text-muted mb-0">Applications Processed</p>
        </div>
        <div class="col-md-3 mb-3">
            <h3 class="text-chmsu fw-bold">95%</h3>
            <p class="text-muted mb-0">Success Rate</p>
        </div>
        <div class="col-md-3 mb-3">
            <h3 class="text-chmsu fw-bold">24/7</h3>
            <p class="text-muted mb-0">System Availability</p>
        </div>
        <div class="col-md-3 mb-3">
            <h3 class="text-chmsu fw-bold">Fast</h3>
            <p class="text-muted mb-0">Processing Time</p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
