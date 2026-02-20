<?php
session_start();
include('../config/db_connect.php');
include('../config/constants.php');

if(!isset($_SESSION['auth_user'])) header("Location: ../login.php");

// Fetch Hostel Rules
$hostel_stmt = $conn->query("SELECT hostel_id, rules FROM Hostel LIMIT 1");
$hostel = $hostel_stmt->fetch();

// Fetch All Rooms with availability info
$rooms_stmt = $conn->query("SELECT room_id, room_number, floor, capacity, available_beds FROM room ORDER BY floor ASC, room_number ASC");
$all_rooms = $rooms_stmt->fetchAll();

include('../includes/header.php');
?>

<div class="row justify-content-center animate-fadeIn">
    <div class="col-lg-10">
        <div class="uni-card uni-card-gold">
            <div class="card-body p-4">
                <h4 class="fw-bold mb-1"><i class="fas fa-edit text-gold me-2"></i>Hostel Application Form</h4>
                <p class="small mb-4" style="color: var(--text-muted);">Complete all fields below to submit your accommodation request.</p>
                
                <form action="process_application.php" method="POST" id="applicationForm">
                    <!-- Rules Section -->
                    <div class="rules-box mb-4">
                        <h6><i class="fas fa-scroll me-2"></i>Hostel Rules & Regulations</h6>
                        <p class="mb-3"><?= nl2br($hostel['rules']) ?></p>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="rulesCheck" required style="border-color: var(--gold);">
                            <label class="form-check-label small fw-bold" for="rulesCheck">
                                I have read and agree to all hostel rules and regulations.
                            </label>
                        </div>
                    </div>

                    <!-- Room Selection Section -->
                    <div class="mb-4">
                        <h6 class="fw-bold mb-2"><i class="fas fa-door-open text-gold me-2"></i>Select Your Preferred Room</h6>
                        <p class="small mb-3" style="color: var(--text-muted);">
                            <i class="fas fa-info-circle text-gold me-1"></i>
                            Click on an available room to select it. Green rooms have multiple beds, yellow rooms have only one bed left, and red rooms are full.
                        </p>

                        <!-- Legend -->
                        <div class="room-legend mb-3">
                            <span class="legend-item"><span class="legend-dot legend-green"></span> Available (2+ beds)</span>
                            <span class="legend-item"><span class="legend-dot legend-yellow"></span> Almost Full (1 bed)</span>
                            <span class="legend-item"><span class="legend-dot legend-red"></span> Full (0 beds)</span>
                        </div>

                        <!-- Room Grid -->
                        <div class="room-grid">
                            <?php foreach($all_rooms as $r):
                                $beds = $r['available_beds'];
                                $occupied = $r['capacity'] - $beds;
                                if($beds >= 2) {
                                    $status_class = 'room-card-green';
                                    $status_label = 'Available';
                                    $status_icon = 'fa-check-circle';
                                    $is_full = false;
                                } elseif($beds == 1) {
                                    $status_class = 'room-card-yellow';
                                    $status_label = '1 Bed Left';
                                    $status_icon = 'fa-exclamation-circle';
                                    $is_full = false;
                                } else {
                                    $status_class = 'room-card-red';
                                    $status_label = 'Full';
                                    $status_icon = 'fa-ban';
                                    $is_full = true;
                                }
                            ?>
                            <div class="room-card <?= $status_class ?> <?= $is_full ? 'room-card-disabled' : '' ?>"
                                 data-room-id="<?= $r['room_id'] ?>"
                                 data-full="<?= $is_full ? '1' : '0' ?>"
                                 <?= !$is_full ? 'onclick="selectRoom(this)"' : '' ?>>
                                
                                <div class="room-card-header">
                                    <span class="room-number">Room <?= htmlspecialchars($r['room_number']) ?></span>
                                    <span class="room-status-badge <?= $status_class ?>-badge">
                                        <i class="fas <?= $status_icon ?> me-1"></i><?= $status_label ?>
                                    </span>
                                </div>

                                <div class="room-card-body">
                                    <div class="room-info-row">
                                        <div class="room-info-item">
                                            <i class="fas fa-layer-group"></i>
                                            <span>Floor <?= htmlspecialchars($r['floor']) ?></span>
                                        </div>
                                        <div class="room-info-item">
                                            <i class="fas fa-bed"></i>
                                            <span><?= $r['capacity'] ?> Beds</span>
                                        </div>
                                    </div>
                                    
                                    <!-- Bed Occupancy Visual -->
                                    <div class="bed-visual">
                                        <?php for($i = 0; $i < $r['capacity']; $i++): ?>
                                            <span class="bed-dot <?= $i < $occupied ? 'bed-occupied' : 'bed-free' ?>"
                                                  title="<?= $i < $occupied ? 'Occupied' : 'Available' ?>">
                                                <i class="fas fa-user"></i>
                                            </span>
                                        <?php endfor; ?>
                                    </div>

                                    <div class="room-card-footer">
                                        <span class="beds-count"><?= $beds ?> / <?= $r['capacity'] ?> beds free</span>
                                        <button type="button" class="btn-view-residents" 
                                                onclick="event.stopPropagation(); viewResidents(<?= $r['room_id'] ?>)">
                                            <i class="fas fa-users me-1"></i>View
                                        </button>
                                    </div>
                                </div>

                                <!-- Selection Check Mark -->
                                <div class="room-selected-check">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>

                        <input type="hidden" name="preferred_room_id" id="preferred_room_id">
                        <div id="room-selection-error" class="text-danger small mt-2" style="display:none;">
                            <i class="fas fa-exclamation-triangle me-1"></i>Please select a room before submitting.
                        </div>
                    </div>

                    <!-- Form Fields -->
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="uni-form-label">Phone Number</label>
                            <input 
                                type="tel" 
                                name="phone" 
                                class="form-control uni-form-control" 
                                placeholder="09XXXXXXXXX" 
                                pattern="^(09|\+959)[0-9]{7,9}$" 
                                title="Please enter a valid phone number starting with 09 or +959."
                                required
                            >
                            <div class="form-text">Format: 09... or +959...</div>
                        </div>
                        <div class="col-md-6">
                            <label class="uni-form-label">Current Academic Year</label>
                            <select name="year" class="form-select uni-form-select" required>
                                <option value="1">1st Year</option>
                                <option value="2">2nd Year</option>
                                <option value="3">3rd Year</option>
                                <option value="4">4th Year</option>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="uni-form-label">Permanent Address (State/Region)</label>
                            <select name="address" class="form-select uni-form-select" required>
                                <option value="">Select your home region...</option>
                                <?php foreach($PRIORITY_ZONES as $region => $score): ?>
                                    <option value="<?= $region ?>"><?= $region ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="form-text small" style="color: var(--text-muted); margin-top: 6px;">
                                <i class="fas fa-info-circle text-gold me-1"></i>
                                Priority is automatically calculated based on your distance from Yangon.
                            </div>
                        </div>
                    </div>

                    <input type="hidden" name="hostel_id" value="<?= $hostel['hostel_id'] ?>">
                    <button type="submit" name="apply_btn" class="btn btn-uni-primary w-100 mt-4 py-2" onclick="return validateRoomSelection()">
                        Submit Application <i class="fas fa-chevron-right ms-2"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Room Residents Modal -->
<div class="modal fade" id="residentsModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-users me-2"></i>Current Residents — <span id="modalRoomTitle"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="residentsModalBody">
                <div class="text-center py-4">
                    <div class="spinner-border text-gold" role="status"></div>
                    <p class="small mt-2 mb-0" style="color: var(--text-muted);">Loading residents...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Room Selection
function selectRoom(card) {
    // Remove previous selection
    document.querySelectorAll('.room-card.selected').forEach(c => c.classList.remove('selected'));
    
    // Select this card
    card.classList.add('selected');
    document.getElementById('preferred_room_id').value = card.dataset.roomId;
    
    // Hide error
    document.getElementById('room-selection-error').style.display = 'none';
}

// Validate Room Selection on Submit
function validateRoomSelection() {
    const roomId = document.getElementById('preferred_room_id').value;
    if(!roomId) {
        document.getElementById('room-selection-error').style.display = 'block';
        // Scroll to room section
        document.querySelector('.room-grid').scrollIntoView({ behavior: 'smooth', block: 'center' });
        return false;
    }
    return true;
}

// View Residents via AJAX
function viewResidents(roomId) {
    const modal = new bootstrap.Modal(document.getElementById('residentsModal'));
    const body = document.getElementById('residentsModalBody');
    const title = document.getElementById('modalRoomTitle');
    
    // Reset modal
    body.innerHTML = `
        <div class="text-center py-4">
            <div class="spinner-border text-gold" role="status"></div>
            <p class="small mt-2 mb-0" style="color: var(--text-muted);">Loading residents...</p>
        </div>`;
    
    modal.show();
    
    fetch('get_room_residents.php?room_id=' + roomId)
        .then(res => res.json())
        .then(data => {
            if(data.error) {
                body.innerHTML = `<div class="alert alert-danger uni-alert py-2 small"><i class="fas fa-exclamation-triangle me-2"></i>${data.error}</div>`;
                return;
            }
            
            title.textContent = 'Room ' + data.room.room_number;
            
            // Room Info Summary
            let html = `
                <div class="status-box mb-3">
                    <div>
                        <span class="small" style="color: var(--text-muted);">Floor ${data.room.floor}</span>
                        <div class="fw-bold">Room ${data.room.room_number}</div>
                    </div>
                    <span class="badge-uni-navy">${data.room.available_beds} / ${data.room.capacity} beds free</span>
                </div>`;
            
            if(data.residents.length === 0) {
                html += `
                    <div class="text-center py-3">
                        <i class="fas fa-door-open fa-2x mb-2" style="color: var(--text-muted);"></i>
                        <p class="small mb-0" style="color: var(--text-muted);">No students are currently assigned to this room.</p>
                    </div>`;
            } else {
                html += `
                    <h6 class="section-title" style="font-size: 0.9rem;"><i class="fas fa-user-friends"></i> Current Occupants</h6>
                    <div class="table-responsive">
                        <table class="uni-table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Year</th>
                                    <th>Region</th>
                                </tr>
                            </thead>
                            <tbody>`;
                
                data.residents.forEach(r => {
                    html += `
                                <tr>
                                    <td class="fw-bold">${escapeHtml(r.name)}</td>
                                    <td>${r.year ? 'Year ' + escapeHtml(String(r.year)) : '—'}</td>
                                    <td><span class="badge-uni-navy">${r.address ? escapeHtml(r.address) : '—'}</span></td>
                                </tr>`;
                });
                
                html += `
                            </tbody>
                        </table>
                    </div>`;
            }
            
            body.innerHTML = html;
        })
        .catch(err => {
            body.innerHTML = `<div class="alert alert-danger uni-alert py-2 small"><i class="fas fa-exclamation-triangle me-2"></i>Failed to load residents.</div>`;
        });
}

// Helper: Escape HTML
function escapeHtml(text) {
    const div = document.createElement('div');
    div.appendChild(document.createTextNode(text));
    return div.innerHTML;
}
</script>

<?php include('../includes/footer.php'); ?>