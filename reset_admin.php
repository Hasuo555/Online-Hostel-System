<?php
// Include your database connection
include('config/db_connect.php');

echo "<h3>Admin Password Reset Tool</h3>";

// 1. The email we are fixing
$email = 'admin@hostel.com';
// 2. The password we want to set
$new_password = 'admin123';

// 3. Generate a fresh, valid hash
$new_hash = password_hash($new_password, PASSWORD_DEFAULT);

try {
    // Check if the admin exists first
    $check = $conn->prepare("SELECT * FROM admin WHERE email = ?");
    $check->execute([$email]);
    
    if($check->rowCount() > 0) {
        // Update the existing admin
        $update = $conn->prepare("UPDATE admin SET password = ? WHERE email = ?");
        $update->execute([$new_hash, $email]);
        echo "<p style='color:green'>✅ Success! Password for <b>$email</b> has been reset to: <b>$new_password</b></p>";
    } else {
        // Create the admin if they don't exist
        $insert = $conn->prepare("INSERT INTO admin (name, email, password) VALUES (?, ?, ?)");
        $insert->execute(['Main Admin', $email, $new_hash]);
        echo "<p style='color:green'>✅ Success! Created new admin <b>$email</b> with password: <b>$new_password</b></p>";
    }
    
    echo "<p>You can now <a href='login.php'>Login Here</a>.</p>";
    echo "<p><i>Please delete this file after use.</i></p>";

} catch(PDOException $e) {
    echo "<p style='color:red'>❌ Error: " . $e->getMessage() . "</p>";
}
?>