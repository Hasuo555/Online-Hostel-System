<?php
session_start();
include('../config/db_connect.php');

if(!isset($_SESSION['auth_user']) || $_SESSION['auth_user']['role'] !== 'student') {
    header("Location: ../login.php");
    exit();
}

$student_id = $_SESSION['auth_user']['id'];

// Fetch My Room Info
$stmt = $conn->prepare("SELECT room_id FROM student WHERE student_id = ?");
$stmt->execute([$student_id]);
$student = $stmt->fetch();
$room_id = $student['room_id'] ?? null;

include('../includes/header.php');
?>

<div class="row g-4 animate-fadeIn">
    <!-- Sidebar -->
    <div class="col-md-4 mb-4">
        <div class="uni-sidebar-profile mb-3">
            <div class="profile-icon">
                <i class="fas fa-user-graduate"></i>
            </div>
            <h5 class="fw-bold"><?= htmlspecialchars($_SESSION['auth_user']['name']) ?></h5>
            <p class="student-id mb-0">Student ID: #<?= $student_id ?></p>
        </div>
        
        <div class="uni-sidebar-nav list-group">
            <a href="dashboard.php" class="list-group-item list-group-item-action">
                <i class="fas fa-th-large me-2"></i> Dashboard
            </a>
            <a href="my_room.php" class="list-group-item list-group-item-action active">
                <i class="fas fa-door-open me-2"></i> My Room
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="col-md-8">
        <?php if(!$room_id): ?>
            <div class="uni-card uni-card-gold">
                <div class="card-body">
                    <div class="empty-state">
                        <?php 
                        // Check if application exists and is rejected
                        $app_stmt = $conn->prepare("SELECT status FROM hostel_form WHERE student_id = ?");
                        $app_stmt->execute([$student_id]);
                        $app_status = $app_stmt->fetchColumn(); // 'Pending', 'Approved', 'Rejected', or false
                        ?>

                        <?php if($app_status === 'Rejected'): ?>
                            <div class="empty-icon text-danger" style="background-color: #fee2e2; color: #dc2626;">
                                <i class="fas fa-times-circle"></i>
                            </div>
                            <h5 class="text-danger fw-bold">Application Rejected</h5>
                            <p class="text-muted">Your application for a hostel room was not successful. <br>Please check your dashboard or contact the admin for more information.</p>
                        <?php else: ?>
                            <div class="empty-icon">
                                <i class="fas fa-bed"></i>
                            </div>
                            <h5>No Room Assigned Yet</h5>
                            <p>Your application is either pending or you haven't applied yet. Check your dashboard for status updates.</p>
                        <?php endif; ?>
                        
                        <a href="dashboard.php" class="btn btn-uni-outline px-4 mt-3">
                            <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
                        </a>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <?php
            // Fetch Room Details
            $room_stmt = $conn->prepare("SELECT room_number, floor FROM room WHERE room_id = ?");
            $room_stmt->execute([$room_id]);
            $room = $room_stmt->fetch();
            ?>
            
            <!-- Room Information -->
            <div class="uni-card uni-card-gold mb-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0"><i class="fas fa-door-open text-gold me-2"></i>Room Information</h5>
                        <span class="badge-uni-success" style="font-size: 0.9rem; padding: 8px 16px;">
                            <i class="fas fa-check-circle me-1"></i> Room <?= htmlspecialchars($room['room_number']) ?>
                        </span>
                    </div>
                    <hr class="divider">
                    <div class="row text-center">
                        <div class="col-6" style="border-right: 1px solid var(--border-color);">
                            <p class="text-uppercase small fw-bold mb-1" style="color: var(--text-muted); letter-spacing: 0.5px;">Room Number</p>
                            <h4 class="fw-bold text-navy"><?= htmlspecialchars($room['room_number']) ?></h4>
                        </div>
                        <div class="col-6">
                            <p class="text-uppercase small fw-bold mb-1" style="color: var(--text-muted); letter-spacing: 0.5px;">Floor Level</p>
                            <h4 class="fw-bold text-navy">Floor <?= htmlspecialchars($room['floor']) ?></h4>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Roommates -->
            <div class="uni-card">
                <div class="card-body p-4">
                    <h5 class="section-title"><i class="fas fa-user-friends"></i> My Roommates</h5>
                    
                    <?php
                    $mate_stmt = $conn->prepare("SELECT name, year, address, phone FROM student WHERE room_id = ? AND student_id != ?");
                    $mate_stmt->execute([$room_id, $student_id]);
                    
                    if($mate_stmt->rowCount() > 0):
                    ?>
                        <div class="table-responsive">
                            <table class="uni-table">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Year</th>
                                        <th>Home Region</th>
                                        <th>Phone</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($mate = $mate_stmt->fetch()): ?>
                                    <tr>
                                        <td class="fw-bold"><?= htmlspecialchars($mate['name']) ?></td>
                                        <td><?= htmlspecialchars($mate['year']) ?></td>
                                        <td><span class="badge-uni-navy"><?= htmlspecialchars($mate['address']) ?></span></td>
                                        <td><?= htmlspecialchars($mate['phone']) ?></td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="status-box" style="justify-content: center;">
                            <div class="text-center">
                                <i class="fas fa-info-circle text-gold me-2"></i>
                                <span style="color: var(--text-secondary);">No roommates have been assigned to this room yet.</span>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include('../includes/footer.php'); ?>