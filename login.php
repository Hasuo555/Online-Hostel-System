<?php
session_start();
include('config/db_connect.php');

if(isset($_POST['login_btn'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Validate UIT email format (allow admin email)
    $admin_email = 'admin@hostel.com'; // Admin email (existing in database)
    if($email !== strtolower($email)) {
        $error = "Email must be in lowercase only.";
    } elseif(!str_ends_with(strtolower($email), '@uit.edu.mm') && strtolower($email) !== strtolower($admin_email)) {
        $error = "Only UIT students (@uit.edu.mm) are allowed to register or log in.";
    } else {
        // 1. Try Student Login
        $stmt = $conn->prepare("SELECT * FROM student WHERE email = ?");
        $stmt->execute([$email]);
        $student = $stmt->fetch();

        if($student && password_verify($password, $student['password'])) {
            $_SESSION['auth_user'] = [
                'id' => $student['student_id'],
                'name' => $student['name'],
                'role' => 'student'
            ];
            header("Location: student/dashboard.php");
            exit();
        }

        // 2. Try Admin Login
        $stmt_admin = $conn->prepare("SELECT * FROM admin WHERE email = ?");
        $stmt_admin->execute([$email]);
        $admin = $stmt_admin->fetch();

        if($admin && password_verify($password, $admin['password'])) {
            $_SESSION['auth_user'] = [
                'id' => $admin['admin_id'],
                'name' => $admin['name'],
                'role' => 'admin'
            ];
            header("Location: admin/dashboard.php");
            exit();
        }

        $error = "Invalid email or password.";
    }
}

include('includes/header.php');
?>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="text-center mb-4">
            <img src="assets/images/uit_logo.png" alt="UIT" class="auth-logo">
            <h3>Login</h3>
        </div>
        
        <?php if(isset($error)): ?>
            <div class="alert alert-danger uni-alert py-2 small">
                <i class="fas fa-exclamation-triangle me-2"></i><?= $error ?>
            </div>
        <?php endif; ?>

        <?php if(isset($_SESSION['success'])): ?>
            <div class="alert alert-success uni-alert py-2 small">
                <i class="fas fa-check-circle me-2"></i><?= $_SESSION['success'] ?>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="mb-3">
                <label class="uni-form-label">Email Address</label>
                <div class="input-group uni-input-group">
                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                    <input type="email" name="email" class="form-control" placeholder="yourname@uit.edu.mm" pattern="^[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$" title="Email must be in lowercase only" required>
                </div>
            </div>
            
            <div class="mb-4">
                <label class="uni-form-label">Password</label>
                <div class="input-group uni-input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" 
                           minlength="8" required>
                </div>
            </div>

            <button type="submit" name="login_btn" class="btn btn-uni-primary w-100 py-2">
                Sign In <i class="fas fa-arrow-right ms-2"></i>
            </button>
        </form>

        <div class="mt-4 text-center">
            <p class="small mb-0" style="color: var(--text-muted);">
                New student? <a href="register.php" class="fw-bold" style="color: var(--teal);">Create an account</a>
            </p>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>