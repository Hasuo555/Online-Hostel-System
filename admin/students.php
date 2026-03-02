<?php
session_start();
include('../config/db_connect.php');

// Security Check
if(!isset($_SESSION['auth_user']) || $_SESSION['auth_user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Handle Delete Action with Room Management
if(isset($_POST['delete_student'])) {
    $student_id = $_POST['student_id'];
    
    try {
        // Start transaction for data integrity
        $conn->beginTransaction();
        
        // 1. Get student's current room assignment before deletion
        $stmt = $conn->prepare("SELECT room_id, name FROM student WHERE student_id = ?");
        $stmt->execute([$student_id]);
        $student = $stmt->fetch();
        
        if(!$student) {
            throw new Exception("Student not found.");
        }
        
        $room_id = $student['room_id'];
        $student_name = $student['name'];
        
        // 2. If student has a room assigned, update the room
        if($room_id) {
            // Update room: increase available beds
            $update_room = $conn->prepare("UPDATE room SET available_beds = available_beds + 1 WHERE room_id = ?");
            $update_room->execute([$room_id]);
            
            // Verify room update
            if($update_room->rowCount() == 0) {
                throw new Exception("Failed to update room availability.");
            }
            
            // Check if room becomes fully available
            $check_room = $conn->prepare("SELECT capacity, available_beds FROM room WHERE room_id = ?");
            $check_room->execute([$room_id]);
            $room_info = $check_room->fetch();
            
            if($room_info && $room_info['available_beds'] >= $room_info['capacity']) {
                // Room is now fully available - you could add status field if needed
                // For now, we just update the available beds count
            }
        }
        
        // 3. Delete any hostel applications for this student
        $delete_applications = $conn->prepare("DELETE FROM hostel_form WHERE student_id = ?");
        $delete_applications->execute([$student_id]);
        
        // 4. Delete the student record
        $delete_student = $conn->prepare("DELETE FROM student WHERE student_id = ?");
        $delete_student->execute([$student_id]);
        
        if($delete_student->rowCount() == 0) {
            throw new Exception("Failed to delete student record.");
        }
        
        // Commit transaction
        $conn->commit();
        
        // Success message with details
        $message = "Student '$student_name' deleted successfully.";
        if($room_id) {
            $message .= " Room has been vacated and is now available.";
        }
        
        $_SESSION['status'] = $message;
        $_SESSION['status_code'] = "success";
        
    } catch(PDOException $e) {
        // Rollback transaction on error
        $conn->rollback();
        $_SESSION['status'] = "Database error: " . $e->getMessage();
        $_SESSION['status_code'] = "error";
        
    } catch(Exception $e) {
        // Rollback transaction on error
        $conn->rollback();
        $_SESSION['status'] = $e->getMessage();
        $_SESSION['status_code'] = "error";
    }
    
    header("Location: students.php");
    exit();
}

include('../includes/header.php');
?>

<div class="animate-fadeIn">
    <?php if(isset($_SESSION['status'])): ?>
        <div id="status-alert" class="alert alert-<?= ($_SESSION['status_code'] == 'success') ? 'success' : 'danger'; ?> uni-alert alert-dismissible fade show" role="alert">
            <i class="fas <?= ($_SESSION['status_code'] == 'success') ? 'fa-check-circle' : 'fa-exclamation-triangle'; ?> me-2"></i> 
            <?= $_SESSION['status']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['status']); unset($_SESSION['status_code']); ?>
    <?php endif; ?>

    <div class="uni-card">
        <div class="card-body">
            <div class="d-flex align-items-center gap-3 mb-4">
                <a href="dashboard.php" class="btn btn-uni-outline btn-sm px-2 py-1">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h5 class="mb-0 fw-bold"><i class="fas fa-user-graduate text-gold me-2"></i>All Registered Students</h5>
            </div>

            <div class="table-responsive">
                <table class="uni-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Student Name</th>
                            <th>Contact Info</th>
                            <th>Home Region</th>
                            <th>Room Assignment</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT s.*, r.room_number 
                                  FROM student s 
                                  LEFT JOIN room r ON s.room_id = r.room_id 
                                  ORDER BY s.student_id DESC";
                        
                        $stmt = $conn->query($query);
                        $total_students = $stmt->rowCount();
                        $counter = $total_students;
                        while($row = $stmt->fetch()):
                        ?>
                        <tr>
                            <td><span class="fw-bold" style="color: var(--text-muted);">#<?= $counter-- ?></span></td>
                            <td>
                                <div class="fw-bold"><?= $row['name'] ?></div>
                                <small style="color: var(--text-muted);">Year <?= $row['year'] ?? 'N/A' ?></small>
                            </td>
                            <td>
                                <div class="small"><i class="fas fa-envelope me-1 text-gold"></i> <?= $row['email'] ?></div>
                                <div class="small"><i class="fas fa-phone me-1 text-gold"></i> <?= $row['phone'] ?? 'N/A' ?></div>
                            </td>
                            <td>
                                <?php if($row['address']): ?>
                                    <span class="badge-uni-navy"><?= $row['address'] ?></span>
                                <?php else: ?>
                                    <span class="small" style="color: var(--text-muted);">Not provided</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($row['room_number']): ?>
                                    <span class="badge-uni-success"><i class="fas fa-door-open me-1"></i> Room <?= $row['room_number'] ?></span>
                                <?php else: ?>
                                    <span class="badge-uni-pending">Unassigned</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <button type="button" class="btn btn-uni-danger-outline btn-sm delete-btn" 
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteModal"
                                        data-id="<?= $row['student_id'] ?>" 
                                        data-name="<?= htmlspecialchars($row['name']) ?>"
                                        title="Delete Student">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border: none; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
            <div class="modal-header border-0 bg-danger text-white" style="border-radius: 12px 12px 0 0;">
                <h5 class="modal-title fw-bold"><i class="fas fa-exclamation-triangle me-2"></i>Confirm Deletion</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <div class="mb-3">
                    <i class="fas fa-trash-alt text-danger fa-3x mb-3 animate-fadeIn"></i>
                    <h5 class="fw-bold">Delete Student?</h5>
                    <p class="text-muted mb-0">Are you sure you want to delete <span id="deleteUserName" class="fw-bold text-dark"></span>?<br>This action cannot be undone.</p>
                </div>
            </div>
            <div class="modal-footer border-0 p-3 bg-light" style="border-radius: 0 0 12px 12px;">
                <form action="" method="POST">
                    <input type="hidden" name="student_id" id="deleteUserId">
                    <button type="button" class="btn btn-light border px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="delete_student" class="btn btn-danger px-4">
                        <i class="fas fa-trash-alt me-1"></i> Delete Student
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Modal Logic
        var deleteModal = document.getElementById('deleteModal');
        deleteModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            var studentId = button.getAttribute('data-id');
            var studentName = button.getAttribute('data-name');
            
            var modalIdInput = deleteModal.querySelector('#deleteUserId');
            var modalNameSpan = deleteModal.querySelector('#deleteUserName');
            
            modalIdInput.value = studentId;
            modalNameSpan.textContent = studentName;
        });

        // Alert Logic
        var alertElement = document.getElementById('status-alert');
        if (alertElement) {
            setTimeout(function() {
                alertElement.classList.remove('show');
                setTimeout(function() { alertElement.remove(); }, 500);
            }, 3000);
        }
    });
</script>

<?php include('../includes/footer.php'); ?>