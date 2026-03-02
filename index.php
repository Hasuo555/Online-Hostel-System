<?php 
session_start();
include('includes/header.php'); 
?>

<div class="hero-section animate-fadeInUp">
    <div class="row align-items-center">
        <div class="col-lg-7">
            <p class="mb-2" style="color: var(--brown-light); font-weight: 600; font-size: 0.9rem; letter-spacing: 1px; text-transform: uppercase;">University of Information Technology</p>
            <h2><span class="accent-text">Online Hostel Management System</span></h2>
            <p class="mt-3 mb-4">Apply for hostel accommodation, track your application in real-time, and get allocated to a room — all in one place.</p>
            <a href="register.php" class="btn btn-uni-gold btn-lg px-5">
                <i class="fas fa-arrow-right me-2"></i>Apply Now
            </a>
        </div>
        <div class="col-lg-5 d-none d-lg-flex justify-content-center align-items-center">
            <img src="assets/images/uit_logo.png" class="hero-logo" alt="UIT Logo">
        </div>
    </div>
</div>

<!-- How It Works -->
<h5 class="section-title mb-4"><i class="fas fa-list-ol"></i> How It Works</h5>
<div class="row g-4 mb-5">
    <div class="col-md-4" style="animation: fadeInUp 0.6s ease 0.1s both;">
        <div class="feature-card">
            <div class="feature-icon">
                <i class="fas fa-user-plus"></i>
            </div>
            <h5>1. Register & Apply</h5>
            <p>Create your account and fill in the hostel application form with your details.</p>
        </div>
    </div>
    <div class="col-md-4" style="animation: fadeInUp 0.6s ease 0.25s both;">
        <div class="feature-card">
            <div class="feature-icon">
                <i class="fas fa-tasks"></i>
            </div>
            <h5>2. Priority Review</h5>
            <p>Your application is scored by distance priority and reviewed by the administration.</p>
        </div>
    </div>
    <div class="col-md-4" style="animation: fadeInUp 0.6s ease 0.4s both;">
        <div class="feature-card">
            <div class="feature-icon">
                <i class="fas fa-door-open"></i>
            </div>
            <h5>3. Get Your Room</h5>
            <p>Once approved, you're allocated a room and can view your assignment instantly.</p>
        </div>
    </div>
</div>

<!-- Contact -->
<h5 class="section-title mb-4"><i class="fas fa-phone"></i> Contact Us</h5>
<div class="row g-4 mb-5" style="animation: fadeInUp 0.6s ease 0.5s both;">
    <div class="col-md-6">
        <div class="feature-card">
            <div class="feature-icon">
                <i class="fas fa-map-marker-alt"></i>
            </div>
            <h5>Hostel Location</h5>
            <p>MICT Park, Hlaing Township, Yangon</p>
        </div>
    </div>
    <div class="col-md-6">
        <div class="feature-card">
            <div class="feature-icon">
                <i class="fas fa-phone"></i>
            </div>
            <h5>Admin Phone</h5>
            <p><a href="tel:09259883051" class="fw-bold" style="color: var(--teal);">09-259-883-051</a></p>
        </div>
    </div>
</div>

<!-- Bottom CTA -->
<div class="text-center mb-4" style="animation: fadeInUp 0.6s ease 0.6s both;">
    <p style="color: var(--text-secondary); font-size: 0.95rem;">Already have an account? <a href="login.php" class="fw-bold" style="color: var(--teal);">Sign in here</a></p>
</div>

<?php include('includes/footer.php'); ?>