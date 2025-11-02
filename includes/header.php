<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'CHMSU IP System'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <?php 
    // Determine the correct path based on current directory
    $current_dir = dirname($_SERVER['PHP_SELF']);
    $css_path = (strpos($current_dir, '/admin') !== false) ? '../assets/css/style.css' : 'assets/css/style.css';
    ?>
    <link href="<?php echo $css_path; ?>" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-chmsu">
        <div class="container">
            <?php 
            // Determine the correct paths based on current directory
            $current_dir = dirname($_SERVER['PHP_SELF']);
            $is_admin = (strpos($current_dir, '/admin') !== false);
            $logo_path = $is_admin ? '../assets/images/chmsu-logo.png' : 'assets/images/chmsu-logo.png';
            $home_link = $is_admin ? '../index.php' : 'index.php';
            $dashboard_link = $is_admin ? '../dashboard.php' : 'dashboard.php';
            $submit_link = $is_admin ? '../submit_application.php' : 'submit_application.php';
            $admin_link = $is_admin ? 'dashboard.php' : 'admin/dashboard.php';
            $logout_link = $is_admin ? '../logout.php' : 'logout.php';
            ?>
            <a class="navbar-brand d-flex align-items-center" href="<?php echo $home_link; ?>">
                <div class="logo-container me-2">
                    <img src="<?php echo $logo_path; ?>" alt="CHMSU" height="40">
                </div>
                <span>CHMSU IP System</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <?php if (isLoggedIn()): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo $dashboard_link; ?>">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo $submit_link; ?>">Submit Application</a>
                        </li>
                        <?php if (isAdmin()): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo $admin_link; ?>">Admin Panel</a>
                            </li>
                        <?php endif; ?>
                    <?php endif; ?>
                </ul>
                
                <ul class="navbar-nav">
                    <?php if (isLoggedIn()): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user"></i> <?php echo $_SESSION['fullname']; ?>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="<?php echo $dashboard_link; ?>">My Dashboard</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="<?php echo $logout_link; ?>">Logout</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo $is_admin ? '../login.php' : 'login.php'; ?>">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo $is_admin ? '../register.php' : 'register.php'; ?>">Register</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
