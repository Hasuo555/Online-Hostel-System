<?php
session_start();
include('../config/db_connect.php');

if(!isset($_SESSION['auth_user']) || $_SESSION['auth_user']['role'] !== 'admin') header("Location: ../login.php");

$app_id = $_GET['id'] ?? null;

// Handle Allocation Submission
if(isset($_POST['allocate_now'])) {
    $room_id = $_POST['room_id'];
    $app_id = $_POST['app_id'];
    $student_id = $_POST['student_id'];

    try {
        $conn->beginTransaction();

        $stmt_room = $conn->prepare("SELECT available_beds FROM room WHERE room_id = ? FOR UPDATE");
        $stmt_room->execute([$room_id]);
        $room = $stmt_room->fetch();

        if($room['available_beds'] > 0) {
            $upd_stu = $conn->prepare("UPDATE student SET room_id = ? WHERE student_id = ?");
            $upd_stu->execute([$room_id, $student_id]);

            $upd_app = $conn->prepare("UPDATE hostel_form SET status = 'Approved' WHERE application_id = ?");
            $upd_app->execute([$app_id]);

            $upd_room = $conn->prepare("UPDATE room SET available_beds = available_beds - 1 WHERE room_id = ?");
            $upd_room->execute([$room_id]);

            $conn->commit();
            header("Location: applications.php?success=allocated");
            exit();
        } else {
            $error = "Selected room is full!";
        }
    } catch(Exception $e) {
        $conn->rollBack();
        $error = "Allocation Failed: " . $e->getMessage();
    }
}

// Handle Rejection
if(isset($_POST['reject_app'])) {
    $app_id = $_POST['app_id'];
    
    try {
        $stmt = $conn->prepare("UPDATE hostel_form SET status = 'Rejected' WHERE application_id = ?");
        $stmt->execute([$app_id]);
        
        header("Location: applications.php?success=rejected");
        exit();
    } catch(PDOException $e) {
        $error = "Rejection Failed: " . $e->getMessage();
    }
}

// Fetch student details with preferred room
$stmt_stu = $conn->prepare("
    SELECT f.*, s.name, s.student_id, r.room_number as pref_room_number, r.room_id as pref_room_id 
    FROM hostel_form f 
    JOIN student s ON f.student_id = s.student_id 
    LEFT JOIN room r ON f.preferred_room_id = r.room_id
    WHERE f.application_id = ?
");
$stmt_stu->execute([$app_id]);
$details = $stmt_stu->fetch();

include('../includes/header.php');
?>

<div class="row justify-content-center animate-fadeIn">
    <div class="col-md-6">
        <div class="uni-card uni-card-gold">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <a href="applications.php" class="btn btn-uni-outline btn-sm px-2 py-1">
                        <i class="fas fa-arrow-left"></i>
                    </a>
                    <h5 class="fw-bold mb-0"><i class="fas fa-bed text-gold me-2"></i>Allocate Room</h5>
                </div>

                <div class="status-box mb-4">
                    <div>
                        <span class="small" style="color: var(--text-muted);">Assigning room for</span>
                        <div class="fw-bold"><?= $details['name'] ?></div>
                    </div>
                </div>

                <?php if(isset($error)): ?>
                    <div class="alert alert-danger uni-alert py-2 small">
                        <i class="fas fa-exclamation-triangle me-2"></i><?= $error ?>
                    </div>
                <?php endif; ?>

                <form action="" method="POST" id="allocationForm">
                    <input type="hidden" name="app_id" value="<?= $app_id ?>">
                    <input type="hidden" name="student_id" value="<?= $details['student_id'] ?>">
                    
                    <div class="mb-4">
                        <label class="uni-form-label">Select Available Room</label>
                        
                        <?php if($details['pref_room_number']): ?>
                            <div class="alert alert-info uni-alert py-2 mb-2 d-flex align-items-center">
                                <i class="fas fa-heart text-danger me-2"></i>
                                <div>
                                    <span class="small text-muted d-block" style="line-height:1;">Student Preference</span>
                                    <span class="fw-bold text-navy">Room <?= $details['pref_room_number'] ?></span>
                                </div>
                            </div>
                        <?php endif; ?>

                        <select name="room_id" class="form-select uni-form-select" required>
                            <option value="">— Choose a room —</option>
                            <?php
                            $rooms = $conn->query("SELECT * FROM room WHERE available_beds > 0");
                            while($r = $rooms->fetch()):
                                $is_preferred = ($r['room_id'] == $details['pref_room_id']);
                                $selected = $is_preferred ? 'selected' : '';
                                $pref_label = $is_preferred ? ' (⭐ Preferred)' : '';
                            ?>
                            <option value="<?= $r['room_id'] ?>" <?= $selected ?>>
                                Room <?= $r['room_number'] ?> (Floor <?= $r['floor'] ?>) — <?= $r['available_beds'] ?> beds left<?= $pref_label ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-uni-danger-outline w-50" data-bs-toggle="modal" data-bs-target="#rejectModal">
                            <i class="fas fa-times-circle me-1"></i> Reject
                        </button>
                        <button type="submit" name="allocate_now" class="btn btn-uni-success w-50">
                            <i class="fas fa-check me-1"></i> Allocate
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Rejection Confirmation Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border: none; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
            <div class="modal-header border-0 bg-danger text-white" style="border-radius: 12px 12px 0 0;">
                <h5 class="modal-title fw-bold"><i class="fas fa-exclamation-triangle me-2"></i>Confirm Rejection</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <div class="mb-3">
                    <i class="fas fa-user-times text-danger fa-3x mb-3 animate-fadeIn"></i>
                    <h5 class="fw-bold">Are you sure?</h5>
                    <p class="text-muted mb-0">Do you really want to reject <span class="fw-bold text-dark"><?= $details['name'] ?></span>'s application?<br>This action cannot be undone immediately.</p>
                </div>
            </div>
            <div class="modal-footer border-0 p-3 bg-light" style="border-radius: 0 0 12px 12px;">
                <button type="button" class="btn btn-light border px-4" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" name="reject_app" form="allocationForm" class="btn btn-danger px-4" formnovalidate>
                    <i class="fas fa-times-circle me-1"></i> Confirm Reject
                </button>
            </div>
        </div>
    </div>
</div>

<?php include('../includes/footer.php'); ?>