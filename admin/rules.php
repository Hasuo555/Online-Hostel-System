<?php
session_start();
include('../config/db_connect.php');
if(!isset($_SESSION['auth_user']) || $_SESSION['auth_user']['role'] !== 'admin') header("Location: ../login.php");

if(isset($_POST['update_rules'])) {
    $rules = $_POST['rules_text'];
    $stmt = $conn->prepare("UPDATE hostel SET rules = ? WHERE hostel_id = 1");
    $stmt->execute([$rules]);
    $success = "Rules updated successfully!";
}

$hostel = $conn->query("SELECT rules FROM hostel WHERE hostel_id = 1")->fetch();
include('../includes/header.php');
?>

<div class="row justify-content-center animate-fadeIn">
    <div class="col-md-8">
        <div class="uni-card uni-card-gold">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <a href="dashboard.php" class="btn btn-uni-outline btn-sm px-2 py-1">
                        <i class="fas fa-arrow-left"></i>
                    </a>
                    <h5 class="fw-bold mb-0"><i class="fas fa-scroll text-gold me-2"></i>Hostel Rules & Regulations</h5>
                </div>

                <?php if(isset($success)): ?>
                    <div class="alert alert-success uni-alert py-2 small">
                        <i class="fas fa-check-circle me-2"></i><?= $success ?>
                    </div>
                <?php endif; ?>

                <form action="" method="POST">
                    <textarea name="rules_text" class="form-control uni-form-control mb-4" rows="12" style="font-size:0.9rem; line-height:1.7;"><?= $hostel['rules'] ?></textarea>
                    <button type="submit" name="update_rules" class="btn btn-uni-primary w-100 py-2">
                        <i class="fas fa-save me-2"></i>Save Rules
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include('../includes/footer.php'); ?>