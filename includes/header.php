<?php
// Determine the correct base path based on current directory
$current_dir = basename(dirname(__FILE__));
$base_path = (strpos($_SERVER['PHP_SELF'], '/student/') !== false || strpos($_SERVER['PHP_SELF'], '/admin/') !== false) ? '../' : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Hostel Management System</title>
    <meta name="description" content="University Hostel Management System — Smart, priority-based room allocation for students.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <?php $cssPath = $base_path . 'assets/css/style.css'; ?>
    <link rel="stylesheet" href="<?= $cssPath ?>?v=<?= filemtime($cssPath) ?>">
</head>
<body>

<nav class="navbar navbar-expand-lg uni-navbar">
    <div class="container">
        <a class="navbar-brand" href="<?= $base_path ?>index.php">
            <img src="<?= $base_path ?>assets/images/uit_logo.png" alt="UIT" class="brand-logo">
            Online Hostel Management System
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <?php if(isset($_SESSION['auth_user'])): ?>
                    
                    <li class="nav-item">
                        <span class="user-greeting">
                            <i class="fas fa-user-circle me-1"></i> <?= $_SESSION['auth_user']['name'] ?>
                        </span>
                    </li>


                    <?php if($_SESSION['auth_user']['role'] == 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= $base_path ?>admin/dashboard.php">
                                <i class="fas fa-th-large me-1"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= $base_path ?>admin/applications.php">
                                <i class="fas fa-file-alt me-1"></i> Applications
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= $base_path ?>admin/students.php">
                                <i class="fas fa-user-graduate me-1"></i> Students
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= $base_path ?>admin/manage_rooms.php">
                                <i class="fas fa-door-open me-1"></i> Rooms
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= $base_path ?>admin/rules.php">
                                <i class="fas fa-scroll me-1"></i> Rules
                            </a>
                        </li>

                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= $base_path ?>student/dashboard.php">
                                <i class="fas fa-th-large me-1"></i> My Status
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= $base_path ?>student/my_room.php">
                                <i class="fas fa-door-open me-1"></i> My Room
                            </a>
                        </li>
                    <?php endif; ?>

                    <li class="nav-item ms-2">
                        <a class="nav-link text-danger" href="<?= $base_path ?>logout.php">
                            <i class="fas fa-sign-out-alt me-1"></i> Logout
                        </a>
                    </li>

                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base_path ?>index.php">
                            <i class="fas fa-home me-1"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn-uni-gold btn-sm px-3 py-1" href="<?= $base_path ?>login.php" style="font-size:0.85rem;">
                            <i class="fas fa-sign-in-alt me-1"></i> Login
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<div class="container py-4">