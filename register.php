<?php
session_start();
include('config/db_connect.php');

if(isset($_POST['register_btn'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Validation Flags
    $errors = [];

    // 1. Name Validation
    // Only letters and spaces, max 5 words
    if(empty($name)) {
        $errors[] = "Name is required.";
    } elseif(!preg_match("/^[a-zA-Z ]*$/", $name)) {
        $errors[] = "Name must only contain letters and spaces.";
    } elseif(str_word_count($name) > 5) {
        $errors[] = "Name cannot exceed 5 words.";
    }

    // 2. Email Validation
    // Must end with @gmail.com, must be lowercase
    if(empty($email)) {
        $errors[] = "Email is required.";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    } elseif(!str_ends_with($email, '@gmail.com')) {
        $errors[] = "Only @gmail.com addresses are allowed.";
    } elseif(preg_match('/[A-Z]/', $email)) {
        $errors[] = "Email must be in lowercase (no capital letters).";
    }

    // 3. Password Validation
    // At least 8 characters
    if(empty($password)) {
        $errors[] = "Password is required.";
    } elseif(strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters long.";
    }

    if(empty($errors)) {
        $check_mail = $conn->prepare("SELECT email FROM student WHERE email = ?");
        $check_mail->execute([$email]);

        if($check_mail->rowCount() > 0) {
            $errors[] = "This email is already registered.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO student (name, email, password, eligibility_status) VALUES (?, ?, ?, 1)");
            $stmt->execute([$name, $email, $hashed_password]);

            $_SESSION['success'] = "Account created! You can now login.";
            header("Location: login.php");
            exit();
        }
    }
}

include('includes/header.php');
?>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="text-center mb-4">
            <img src="/Online%20Hostel%20Management%20System/assets/images/uit_logo.png" alt="UIT" class="auth-logo">
            <h3>Create Your Account</h3>
        </div>
        
        <?php if(!empty($errors)): ?>
            <div class="alert mb-4 pb-0" style="background-color: #fee2e2; border-radius: 8px;">
                <div class="d-flex align-items-center mb-2">
                    <i class="fas fa-exclamation-circle text-danger me-2"></i>
                    <span class="text-danger fw-bold">Please fix errors:</span>
                </div>
                <ul class="text-danger small ps-3">
                    <?php foreach($errors as $err): ?>
                        <li><?= $err ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="mb-3">
                <label class="uni-form-label">Full Name</label>
                <div class="input-group uni-input-group">
                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                    <input type="text" name="name" class="form-control" placeholder="Enter your full name" 
                           pattern="^[a-zA-Z ]+$" title="Only letters and spaces allowed." required>
                </div>
                <div class="form-text small text-muted">Maximum 5 words.</div>
            </div>
            <div class="mb-3">
                <label class="uni-form-label">Email Address</label>
                <div class="input-group uni-input-group">
                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                    <input type="email" name="email" class="form-control" placeholder="name@gmail.com" 
                           pattern="[a-z0-9._%+-]+@gmail\.com" title="Must be a lowercase @gmail.com address" required>
                </div>
                <div class="form-text small text-muted">Must be a valid @gmail.com address.</div>
            </div>
            <div class="mb-4">
                <label class="uni-form-label">Password</label>
                <div class="input-group uni-input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="Create a strong password" 
                           minlength="8" required>
                </div>
                <div class="form-text small text-muted">Must be at least 8 characters long.</div>
            </div>
            <button type="submit" name="register_btn" class="btn btn-uni-primary w-100 py-2">
                Create Account <i class="fas fa-arrow-right ms-2"></i>
            </button>
        </form>
        <div class="mt-4 text-center">
            <p class="small" style="color: var(--text-muted);">
                Already have an account? <a href="login.php" class="fw-bold" style="color: var(--teal);">Sign in</a>
            </p>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>