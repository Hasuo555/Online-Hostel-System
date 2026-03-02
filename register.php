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
    // Only letters and spaces, at least 2 words (first name and last name)
    if(empty($name)) {
        $errors[] = "Name is required.";
    } elseif(!preg_match("/^[a-zA-Z ]*$/", $name)) {
        $errors[] = "Name must only contain letters and spaces.";
    } elseif(str_word_count($name) < 2) {
        $errors[] = "Please enter your full name (at least two words).";
    }

    // 2. Email Validation
    // Must end with @uit.edu.mm (UIT students only, admin cannot register)
    $admin_email = 'admin@uit.edu.mm'; // Admin email (cannot register)
    if(empty($email)) {
        $errors[] = "Email is required.";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    } elseif($email !== strtolower($email)) {
        $errors[] = "Email must be in lowercase only.";
    } elseif(strtolower($email) === strtolower($admin_email)) {
        $errors[] = "Admin cannot register. Please use the login page with your admin credentials.";
    } elseif(!str_ends_with(strtolower($email), '@uit.edu.mm')) {
        $errors[] = "Only UIT students (@uit.edu.mm) are allowed to register.";
    }

    // 3. Password Validation
    // At least 8 characters, special characters allowed and encouraged
    if(empty($password)) {
        $errors[] = "Password is required.";
    } elseif(strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters long.";
    } elseif(!preg_match('/[A-Z]/', $password)) {
        $errors[] = "Password must contain at least one uppercase letter.";
    } elseif(!preg_match('/[a-z]/', $password)) {
        $errors[] = "Password must contain at least one lowercase letter.";
    } elseif(!preg_match('/[0-9]/', $password)) {
        $errors[] = "Password must contain at least one number.";
    }
    // Note: Special characters are allowed and encouraged but not required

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
                <div class="form-text small text-muted">Please enter your full name (at least two words).</div>
            </div>
            <div class="mb-3">
                <label class="uni-form-label">Email Address</label>
                <div class="input-group uni-input-group">
                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                    <input type="email" name="email" class="form-control" placeholder="yourname@uit.edu.mm" 
                           pattern="^[a-z0-9._%+-]+@uit\.edu\.mm$" title="Must be a valid UIT email in lowercase (@uit.edu.mm)" required>
                </div>
                <div class="form-text small text-muted">Please use your UIT email (example: yourname@uit.edu.mm).</div>
            </div>
            <div class="mb-4">
                <label class="uni-form-label">Password</label>
                <div class="input-group uni-input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="Create a password" 
                           minlength="8" required>
                </div>
                <div class="form-text small text-muted">Must be at least 8 characters with uppercase, lowercase, and numbers.</div>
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