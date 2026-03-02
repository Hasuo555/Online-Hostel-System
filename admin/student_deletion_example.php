<?php
/**
 * Student Deletion Example - Complete Implementation
 * This file demonstrates the complete student deletion process with room management
 */

session_start();
include('../config/db_connect.php');
include('delete_student_util.php');

// Security Check
if(!isset($_SESSION['auth_user']) || $_SESSION['auth_user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Handle Delete Action
if(isset($_POST['delete_student'])) {
    $student_id = $_POST['student_id'];
    
    // Use the utility function for deletion
    $result = deleteStudentWithRoomManagement($conn, $student_id);
    
    // Set session message
    $_SESSION['status'] = $result['message'];
    $_SESSION['status_code'] = $result['success'] ? 'success' : 'error';
    
    header("Location: student_deletion_example.php");
    exit();
}

// Handle Batch Delete (Optional feature)
if(isset($_POST['batch_delete']) && isset($_POST['selected_students'])) {
    $selected_students = $_POST['selected_students'];
    $success_count = 0;
    $error_count = 0;
    $errors = [];
    
    foreach($selected_students as $student_id) {
        $result = deleteStudentWithRoomManagement($conn, $student_id);
        if($result['success']) {
            $success_count++;
        } else {
            $error_count++;
            $errors[] = "Student ID $student_id: " . $result['message'];
        }
    }
    
    $message = "Batch deletion completed. $success_count students deleted successfully.";
    if($error_count > 0) {
        $message .= " $error_count errors occurred.";
        $_SESSION['batch_errors'] = $errors;
    }
    
    $_SESSION['status'] = $message;
    $_SESSION['status_code'] = $error_count > 0 ? 'warning' : 'success';
    
    header("Location: student_deletion_example.php");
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
        <?php 
        unset($_SESSION['status']); 
        unset($_SESSION['status_code']);
        
        // Show batch errors if any
        if(isset($_SESSION['batch_errors'])): 
        ?>
        <div class="alert alert-warning">
            <h6><i class="fas fa-exclamation-triangle me-2"></i>Errors:</h6>
            <ul class="mb-0">
                <?php foreach($_SESSION['batch_errors'] as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php 
        unset($_SESSION['batch_errors']);
        endif; 
        ?>
    <?php endif; ?>

    <div class="uni-card">
        <div class="card-body">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div class="d-flex align-items-center gap-3">
                    <a href="dashboard.php" class="btn btn-uni-outline btn-sm px-2 py-1">
                        <i class="fas fa-arrow-left"></i>
                    </a>
                    <h5 class="mb-0 fw-bold"><i class="fas fa-user-graduate text-gold me-2"></i>Student Management with Room Updates</h5>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-uni-primary btn-sm" onclick="toggleBatchMode()">
                        <i class="fas fa-check-square me-1"></i> Batch Mode
                    </button>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-users fa-2x text-primary mb-2"></i>
                            <h6 class="card-title">Total Students</h6>
                            <h3 class="text-primary" id="totalStudents">0</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-door-open fa-2x text-success mb-2"></i>
                            <h6 class="card-title">Assigned Rooms</h6>
                            <h3 class="text-success" id="assignedRooms">0</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-bed fa-2x text-warning mb-2"></i>
                            <h6 class="card-title">Available Beds</h6>
                            <h3 class="text-warning" id="availableBeds">0</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-user-times fa-2x text-danger mb-2"></i>
                            <h6 class="card-title">Unassigned</h6>
                            <h3 class="text-danger" id="unassignedStudents">0</h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Batch Actions (Hidden by default) -->
            <div id="batchActions" class="d-none mb-3">
                <div class="alert alert-info">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <i class="fas fa-info-circle me-2"></i>
                            Select students for batch deletion
                        </div>
                        <div>
                            <button type="button" class="btn btn-sm btn-outline-primary me-2" onclick="selectAll()">Select All</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary me-2" onclick="deselectAll()">Deselect All</button>
                            <form action="" method="POST" class="d-inline">
                                <input type="hidden" name="selected_students" id="selectedStudentsInput">
                                <button type="submit" name="batch_delete" class="btn btn-sm btn-danger" onclick="return confirmBatchDelete()">
                                    <i class="fas fa-trash-alt me-1"></i> Delete Selected
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="uni-table">
                    <thead>
                        <tr>
                            <th class="batch-checkbox d-none">
                                <input type="checkbox" id="selectAllCheckbox" onchange="toggleSelectAll()">
                            </th>
                            <th>ID</th>
                            <th>Student Name</th>
                            <th>Contact Info</th>
                            <th>Room Assignment</th>
                            <th>Room Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT s.*, r.room_number, r.capacity, r.available_beds 
                                  FROM student s 
                                  LEFT JOIN room r ON s.room_id = r.room_id 
                                  ORDER BY s.student_id DESC";
                        
                        $stmt = $conn->query($query);
                        $total_students = $stmt->rowCount();
                        $assigned_rooms = 0;
                        $unassigned_students = 0;
                        $total_available_beds = 0;
                        $counter = $total_students;
                        
                        while($row = $stmt->fetch()):
                            if($row['room_id']) $assigned_rooms++;
                            else $unassigned_students++;
                            if($row['available_beds']) $total_available_beds += $row['available_beds'];
                        ?>
                        <tr>
                            <td class="batch-checkbox d-none">
                                <input type="checkbox" class="student-checkbox" value="<?= $row['student_id'] ?>">
                            </td>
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
                                <?php if($row['room_number']): ?>
                                    <span class="badge-uni-success"><i class="fas fa-door-open me-1"></i> Room <?= $row['room_number'] ?></span>
                                <?php else: ?>
                                    <span class="badge-uni-pending">Unassigned</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($row['room_id']): ?>
                                    <div class="small text-muted">
                                        <?= $row['available_beds'] ?>/<?= $row['capacity'] ?> beds available
                                    </div>
                                    <div class="progress" style="height: 4px;">
                                        <?php $occupancy = (($row['capacity'] - $row['available_beds']) / $row['capacity']) * 100; ?>
                                        <div class="progress-bar bg-<?= $occupancy >= 75 ? 'danger' : ($occupancy >= 50 ? 'warning' : 'success') ?>" 
                                             style="width: <?= $occupancy ?>%"></div>
                                    </div>
                                <?php else: ?>
                                    <span class="small text-muted">No room assigned</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <button type="button" class="btn btn-uni-info-outline btn-sm me-1" 
                                        onclick="viewStudentDetails(<?= $row['student_id'] ?>)"
                                        title="View Details">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button type="button" class="btn btn-uni-danger-outline btn-sm delete-btn" 
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteModal"
                                        data-id="<?= $row['student_id'] ?>" 
                                        data-name="<?= htmlspecialchars($row['name']) ?>"
                                        data-room="<?= $row['room_number'] ?: 'Unassigned' ?>"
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
                    <p class="text-muted mb-0">Are you sure you want to delete <span id="deleteUserName" class="fw-bold text-dark"></span>?</p>
                    <p class="text-muted small mb-0">Current room: <span id="deleteUserRoom" class="fw-bold"></span></p>
                    <p class="text-danger small mb-0 mt-2">
                        <i class="fas fa-info-circle me-1"></i>
                        If assigned to a room, the room will be vacated and become available for other students.
                    </p>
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

<!-- Student Details Modal -->
<div class="modal fade" id="detailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Student Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="studentDetailsContent">
                <!-- Content will be loaded via JavaScript -->
            </div>
        </div>
    </div>
</div>

<script>
// Update statistics
document.addEventListener('DOMContentLoaded', function() {
    const totalStudents = <?= $total_students ?>;
    const assignedRooms = <?= $assigned_rooms ?>;
    const unassignedStudents = <?= $unassigned_students ?>;
    const availableBeds = <?= $total_available_beds ?>;
    
    document.getElementById('totalStudents').textContent = totalStudents;
    document.getElementById('assignedRooms').textContent = assignedRooms;
    document.getElementById('unassignedStudents').textContent = unassignedStudents;
    document.getElementById('availableBeds').textContent = availableBeds;
    
    // Modal Logic
    var deleteModal = document.getElementById('deleteModal');
    deleteModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        var studentId = button.getAttribute('data-id');
        var studentName = button.getAttribute('data-name');
        var studentRoom = button.getAttribute('data-room');
        
        var modalIdInput = deleteModal.querySelector('#deleteUserId');
        var modalNameSpan = deleteModal.querySelector('#deleteUserName');
        var modalRoomSpan = deleteModal.querySelector('#deleteUserRoom');
        
        modalIdInput.value = studentId;
        modalNameSpan.textContent = studentName;
        modalRoomSpan.textContent = studentRoom;
    });

    // Alert Logic
    var alertElement = document.getElementById('status-alert');
    if (alertElement) {
        setTimeout(function() {
            alertElement.classList.remove('show');
            setTimeout(function() { alertElement.remove(); }, 500);
        }, 5000);
    }
});

// Batch mode functions
function toggleBatchMode() {
    const batchActions = document.getElementById('batchActions');
    const batchCheckboxes = document.querySelectorAll('.batch-checkbox');
    
    batchActions.classList.toggle('d-none');
    batchCheckboxes.forEach(checkbox => {
        checkbox.classList.toggle('d-none');
    });
}

function toggleSelectAll() {
    const selectAllCheckbox = document.getElementById('selectAllCheckbox');
    const studentCheckboxes = document.querySelectorAll('.student-checkbox');
    
    studentCheckboxes.forEach(checkbox => {
        checkbox.checked = selectAllCheckbox.checked;
    });
}

function selectAll() {
    document.getElementById('selectAllCheckbox').checked = true;
    toggleSelectAll();
}

function deselectAll() {
    document.getElementById('selectAllCheckbox').checked = false;
    toggleSelectAll();
}

function confirmBatchDelete() {
    const selectedCheckboxes = document.querySelectorAll('.student-checkbox:checked');
    if (selectedCheckboxes.length === 0) {
        alert('Please select at least one student to delete.');
        return false;
    }
    
    const selectedIds = Array.from(selectedCheckboxes).map(cb => cb.value);
    document.getElementById('selectedStudentsInput').value = JSON.stringify(selectedIds);
    
    return confirm(`Are you sure you want to delete ${selectedIds.length} student(s)? This action cannot be undone.`);
}

// View student details
function viewStudentDetails(studentId) {
    // This would typically make an AJAX call to get student details
    // For now, we'll show a simple message
    const modal = new bootstrap.Modal(document.getElementById('detailsModal'));
    const content = document.getElementById('studentDetailsContent');
    
    content.innerHTML = `
        <div class="text-center">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2">Loading student details...</p>
        </div>
    `;
    
    modal.show();
    
    // Simulate loading delay
    setTimeout(() => {
        content.innerHTML = `
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>
                Student details for ID: ${studentId} would be loaded here via AJAX.
            </div>
        `;
    }, 1000);
}
</script>

<?php include('../includes/footer.php'); ?>
