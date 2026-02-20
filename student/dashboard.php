<?php
session_start();
include('../config/db_connect.php');

if(!isset($_SESSION['auth_user']) || $_SESSION['auth_user']['role'] !== 'student') {
    header("Location: ../login.php");
    exit();
}

$student_id = $_SESSION['auth_user']['id'];

// Check for existing application
$stmt = $conn->prepare("SELECT status FROM Hostel_Form WHERE student_id = ?");
$stmt->execute([$student_id]);
$application = $stmt->fetch();

include('../includes/header.php');
?>

<div class="row g-4 animate-fadeIn">
    <!-- Sidebar -->
    <div class="col-md-4">
        <div class="uni-sidebar-profile mb-3">
            <div class="profile-icon">
                <i class="fas fa-user-graduate"></i>
            </div>
            <h5 class="fw-bold"><?= $_SESSION['auth_user']['name'] ?></h5>
        </div>
        
        <div class="uni-sidebar-nav list-group">
            <a href="dashboard.php" class="list-group-item list-group-item-action active">
                <i class="fas fa-th-large me-2"></i> Dashboard
            </a>
            <a href="my_room.php" class="list-group-item list-group-item-action">
                <i class="fas fa-door-open me-2"></i> My Room
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="col-md-8">
        <div class="uni-card uni-card-gold">
            <div class="card-body p-4">
                <h4 class="fw-bold mb-4"><i class="fas fa-clipboard-list text-gold me-2"></i>Application Overview</h4>
                
                <?php if(!$application): ?>
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <h5>You haven't applied yet</h5>
                        <p>Complete your profile and agree to the hostel rules to submit your application.</p>
                        <a href="apply.php" class="btn btn-uni-primary px-4">
                            <i class="fas fa-paper-plane me-2"></i> Apply Now
                        </a>
                    </div>
                <?php else: ?>
                    <div class="status-box">
                        <div>
                            <span class="small" style="color: var(--text-muted); display:block;">Current Status</span>
                            <?php if($application['status'] == 'Rejected'): ?>
                                <strong class="text-danger text-uppercase">Application Rejected</strong>
                            <?php else: ?>
                                <strong class="text-navy text-uppercase"><?= $application['status'] ?></strong>
                            <?php endif; ?>
                        </div>
                        <div>
                            <?php if($application['status'] == 'Pending'): ?>
                                <span class="badge-uni-pending"><i class="fas fa-clock me-1"></i> Under Review</span>
                            <?php elseif($application['status'] == 'Approved'): ?>
                                <span class="badge-uni-approved"><i class="fas fa-check-circle me-1"></i> Room Allocated</span>
                            <?php elseif($application['status'] == 'Rejected'): ?>
                                <span class="badge-uni-danger"><i class="fas fa-times-circle me-1"></i> Rejected</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php if($application['status'] == 'Rejected'): ?>
                        <div class="alert alert-danger mt-3 mb-0 border-0" style="background-color: #fee2e2; color: #991b1b;">
                            <div class="d-flex">
                                <i class="fas fa-exclamation-circle mt-1 me-2"></i>
                                <div>
                                    <strong>Application Declined</strong>
                                    <p class="mb-0 small mt-1">We regret to inform you that your hostel application has been declined. Please contact the administration office for more details.</p>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include('../includes/footer.php'); ?>