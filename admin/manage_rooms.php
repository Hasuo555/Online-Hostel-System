<?php
session_start();
include('../config/db_connect.php');

if(!isset($_SESSION['auth_user']) || $_SESSION['auth_user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Handle Delete Action
if(isset($_POST['delete_room'])) {
    $room_id = $_POST['room_id'];


    try {
        $conn->beginTransaction();

        // 1. Find all students assigned to this room
        $find_students = $conn->prepare("SELECT student_id FROM student WHERE room_id = ?");
        $find_students->execute([$room_id]);
        $affected_students = $find_students->fetchAll(PDO::FETCH_COLUMN);

        // 2. Clear room assignment for affected students
        $clear_room = $conn->prepare("UPDATE student SET room_id = NULL WHERE room_id = ?");
        $clear_room->execute([$room_id]);

        // 3. Delete hostel applications for affected students so they must reapply
        if(!empty($affected_students)) {
            $placeholders = implode(',', array_fill(0, count($affected_students), '?'));
            $delete_apps = $conn->prepare("DELETE FROM hostel_form WHERE student_id IN ($placeholders)");
            $delete_apps->execute($affected_students);
        }

        // 4. Delete the room
        $delete_room = $conn->prepare("DELETE FROM room WHERE room_id = ?");
        $delete_room->execute([$room_id]);

        $conn->commit();

        $count = count($affected_students);
        $msg = "Room deleted successfully!";
        if($count > 0) {
            $msg .= " $count student(s) have been unassigned and must reapply.";
        }
        $_SESSION['status'] = $msg;
        $_SESSION['status_code'] = "success";

    } catch(Exception $e) {
        $conn->rollBack();
        $_SESSION['status'] = "Room deletion failed: " . $e->getMessage();
        $_SESSION['status_code'] = "error";
    }

    header("Location: manage_rooms.php");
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
        <?php unset($_SESSION['status']); unset($_SESSION['status_code']); endif; ?>

    <div class="uni-card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="d-flex align-items-center gap-3">
                    <a href="dashboard.php" class="btn btn-uni-outline btn-sm px-2 py-1">
                        <i class="fas fa-arrow-left"></i>
                    </a>
                    <h5 class="mb-0 fw-bold"><i class="fas fa-door-open text-gold me-2"></i>Room Management</h5>
                </div>
                <button class="btn btn-uni-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addRoomModal">
                    <i class="fas fa-plus me-1"></i> Add Room
                </button>
            </div>

            <div class="table-responsive">
                <table class="uni-table">
                    <thead>
                        <tr>
                            <th>Room #</th>
                            <th>Floor</th>
                            <th>Capacity</th>
                            <th>Available Beds</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $rooms = $conn->query("SELECT * FROM room ORDER BY floor ASC, room_number ASC");
                        while($r = $rooms->fetch()):
                        ?>
                        <tr>
                            <td><strong><?= $r['room_number'] ?></strong></td>
                            <td>Floor <?= $r['floor'] ?></td>
                            <td><?= $r['capacity'] ?></td>
                            <td><?= $r['available_beds'] ?></td>
                            <td>
                                <?php if($r['available_beds'] == 0): ?>
                                    <span class="badge-uni-danger"><i class="fas fa-ban me-1"></i> Full</span>
                                <?php else: ?>
                                    <span class="badge-uni-success"><i class="fas fa-check-circle me-1"></i> Available</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <button type="button" class="btn btn-uni-danger-outline btn-sm delete-btn" 
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteRoomModal"
                                        data-id="<?= $r['room_id'] ?>" 
                                        data-room="<?= htmlspecialchars($r['room_number']) ?>"
                                        title="Delete Room">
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

<!-- Add Room Modal -->
<div class="modal fade" id="addRoomModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="add_room.php" method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-plus-circle me-2"></i>Add New Room</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="uni-form-label">Room Number</label>
                    <input type="number" name="room_number" class="form-control uni-form-control" placeholder="e.g. 101" required>
                </div>
                <div class="mb-3">
                    <label class="uni-form-label">Floor</label>
                    <input type="number" name="floor" class="form-control uni-form-control" placeholder="e.g. 1" min="1" max="4" required>
                </div>
                <div class="mb-3">
                    <label class="uni-form-label">Bed Capacity</label>
                    <input type="number" name="capacity" class="form-control uni-form-control" placeholder="e.g. 2" min="1" max="3" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-uni-outline btn-sm" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" name="add_room_btn" class="btn btn-uni-primary btn-sm">Create Room</button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteRoomModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border: none; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
            <div class="modal-header border-0 bg-danger text-white" style="border-radius: 12px 12px 0 0;">
                <h5 class="modal-title fw-bold"><i class="fas fa-exclamation-triangle me-2"></i>Confirm Deletion</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <div class="mb-3">
                    <i class="fas fa-trash-alt text-danger fa-3x mb-3 animate-fadeIn"></i>
                    <h5 class="fw-bold">Delete Room?</h5>
                    <p class="text-muted mb-0">Are you sure you want to delete <span id="deleteRoomName" class="fw-bold text-dark"></span>?<br>This action cannot be undone.</p>
                </div>
            </div>
            <div class="modal-footer border-0 p-3 bg-light" style="border-radius: 0 0 12px 12px;">
                <form action="" method="POST">
                    <input type="hidden" name="room_id" id="deleteRoomId">
                    <button type="button" class="btn btn-light border px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="delete_room" class="btn btn-danger px-4">
                        <i class="fas fa-trash-alt me-1"></i> Delete Room
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Delete Modal Logic
        var deleteModal = document.getElementById('deleteRoomModal');
        deleteModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            var roomId = button.getAttribute('data-id');
            var roomNumber = button.getAttribute('data-room');

            var modalIdInput = deleteModal.querySelector('#deleteRoomId');
            var modalNameSpan = deleteModal.querySelector('#deleteRoomName');

            modalIdInput.value = roomId;
            modalNameSpan.textContent = 'Room ' + roomNumber;
        });

        // Alert auto-dismiss Logic
        var alertElement = document.getElementById('status-alert');
        if (alertElement) {
            setTimeout(function() {
                alertElement.classList.remove('show');
                setTimeout(function() { alertElement.remove(); }, 500);
            }, 3000);
        }

        // Add Room Modal reset
        var addRoomModal = document.getElementById('addRoomModal');
        if (addRoomModal) {
            addRoomModal.addEventListener('hidden.bs.modal', function () {
                addRoomModal.querySelector('form').reset();
            });
        }
    });
</script>

<?php include('../includes/footer.php'); ?>