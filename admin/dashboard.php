<?php
session_start();
include('../config/db_connect.php');

if(!isset($_SESSION['auth_user']) || $_SESSION['auth_user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Stats for the Dashboard
$total_students = $conn->query("SELECT COUNT(*) FROM student")->fetchColumn();
$pending_apps = $conn->query("SELECT COUNT(*) FROM hostel_form WHERE status = 'Pending'")->fetchColumn();
$total_rooms = $conn->query("SELECT COUNT(*) FROM room")->fetchColumn();

include('../includes/header.php');
?>

<div class="pb-5 animate-fadeIn">
    <!-- Page Header -->
    <div class="page-header">
        <h4><i class="fas fa-th-large"></i> Admin Dashboard</h4>
    </div>

    <!-- Stat Cards -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="stat-card stat-card-navy">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-uppercase small fw-bold mb-1" style="opacity:0.8; letter-spacing:0.5px;">Total Students</p>
                            <h2 class="mb-0 fw-bold" style="color:#fff;"><?= $total_students ?></h2>
                        </div>
                        <div style="opacity:0.3;"><i class="fas fa-users fa-2x"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card stat-card-gold">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-uppercase small fw-bold mb-1" style="opacity:0.9; letter-spacing:0.5px;">Pending Applications</p>
                            <h2 class="mb-0 fw-bold" style="color:#fff;"><?= $pending_apps ?></h2>
                        </div>
                        <div style="opacity:0.3;"><i class="fas fa-clock fa-2x"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card stat-card-success">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-uppercase small fw-bold mb-1" style="opacity:0.8; letter-spacing:0.5px;">Total Rooms</p>
                            <h2 class="mb-0 fw-bold" style="color:#fff;"><?= $total_rooms ?></h2>
                        </div>
                        <div style="opacity:0.3;"><i class="fas fa-bed fa-2x"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Management Console -->
    <h5 class="section-title"><i class="fas fa-cogs"></i> Management Console</h5>

    <div class="row g-4">
        <div class="col-md-4">
            <a href="students.php" class="text-decoration-none">
                <div class="console-card hover-lift">
                    <div class="console-icon console-icon-navy">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <h5>View All Students</h5>
                    <p>Manage records and room assignments</p>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="applications.php" class="text-decoration-none">
                <div class="console-card hover-lift">
                    <div class="console-icon console-icon-gold">
                        <i class="fas fa-file-invoice"></i>
                    </div>
                    <h5>Hostel Applications</h5>
                    <p>Review and approve new requests</p>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="manage_rooms.php" class="text-decoration-none">
                <div class="console-card hover-lift">
                    <div class="console-icon console-icon-green">
                        <i class="fas fa-door-open"></i>
                    </div>
                    <h5>Room Management</h5>
<<<<<<< HEAD
                    <p>Add rooms or edit bed availability</p>
=======
                    <p>Add rooms or delete rooms</p>
>>>>>>> bd538bd (Presentation State)
                </div>
            </a>
        </div>
    </div>
</div>

<?php include('../includes/footer.php'); ?>