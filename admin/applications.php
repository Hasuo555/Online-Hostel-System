<?php
session_start();
include('../config/db_connect.php');

if(!isset($_SESSION['auth_user']) || $_SESSION['auth_user']['role'] !== 'admin') header("Location: ../login.php");

include('../includes/header.php');
?>

<div class="animate-fadeIn">
    <div class="uni-card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="d-flex align-items-center gap-3">
                    <a href="dashboard.php" class="btn btn-uni-outline btn-sm px-2 py-1">
                        <i class="fas fa-arrow-left"></i>
                    </a>
                    <h5 class="mb-0 fw-bold"><i class="fas fa-file-alt text-gold me-2"></i>Incoming Applications</h5>
                </div>
                <span class="badge-uni-info"><i class="fas fa-sort-amount-down me-1"></i> Sorted by Distance Priority</span>
            </div>

            <div class="table-responsive">
                <table class="uni-table">
                    <thead>
                        <tr>
                            <th>Student Name</th>
                            <th>Region</th>
                            <th>Priority Score</th>
                            <th>Preferred Room</th>
                            <th>Date Applied</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT f.*, s.name, s.address, r.room_number as pref_room
                                  FROM hostel_form f 
                                  JOIN student s ON f.student_id = s.student_id 
                                  LEFT JOIN room r ON f.preferred_room_id = r.room_id
                                  ORDER BY 
                                    CASE 
                                        WHEN f.status = 'Pending' THEN 1 
                                        ELSE 2 
                                    END ASC,
                                    f.priority_score DESC, 
                                    f.applyDate ASC";
                        
                        $stmt = $conn->query($query);
                        while($row = $stmt->fetch()):
                        ?>
                        <tr>
                            <td><span class="fw-bold"><?= $row['name'] ?></span></td>
                            <td>
                                <span class="badge-uni-navy"><?= $row['address'] ?></span>
                            </td>
                            <td>
                                <span class="<?= $row['priority_score'] >= 80 ? 'score-pill-high' : 'score-pill-normal' ?>">
                                    <?= $row['priority_score'] ?> pts
                                </span>
                            </td>
                            <td>
                                <?php if($row['pref_room']): ?>
                                    <span class="badge-uni-gold"><i class="fas fa-star me-1"></i> Room <?= $row['pref_room'] ?></span>
                                <?php else: ?>
                                    <span class="small text-muted">—</span>
                                <?php endif; ?>
                            </td>

                            <td class="small" style="color: var(--text-secondary);"><?= date('d/m/Y', strtotime($row['applyDate'])) ?></td>

                            <td>
                                <?php if($row['status'] == 'Pending'): ?>
                                    <span class="badge-uni-pending"><i class="fas fa-clock me-1"></i> Pending</span>
                                <?php elseif($row['status'] == 'Approved'): ?>
                                    <span class="badge-uni-approved"><i class="fas fa-check me-1"></i> Approved</span>
                                <?php else: ?>
                                    <span class="badge-uni-info"><?= $row['status'] ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($row['status'] == 'Pending'): ?>
                                    <a href="allocate.php?id=<?= $row['application_id'] ?>" class="btn btn-uni-success btn-sm">
                                        Process <i class="fas fa-arrow-right ms-1"></i>
                                    </a>
                                <?php else: ?>
                                    <button class="btn btn-sm" style="background: var(--bg-body); color: var(--text-muted); border: 1px solid var(--border-color);" disabled>
                                        <i class="fas fa-check me-1"></i> Done
                                    </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include('../includes/footer.php'); ?>