<?php
session_start();
include('../config/db_connect.php');
include('../config/constants.php');

if(isset($_POST['apply_btn'])) {
    $student_id = $_SESSION['auth_user']['id'];
    
    // 1. Clean the input: Remove spaces, dashes, and parentheses
    $phone = str_replace([' ', '-', '(', ')'], '', $_POST['phone']);

    // 2. Validate Format: Starts with 09 or +959, then 7-9 digits
    $phone_pattern = "/^(09|\+959)[0-9]{7,9}$/";

    if (!preg_match($phone_pattern, $phone)) {
        $_SESSION['status'] = "Invalid phone number format";
        $_SESSION['status_code'] = "error";
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit();
    }

    $year = $_POST['year'];
    $address = $_POST['address'];
    $hostel_id = $_POST['hostel_id'];
    $preferred_room_id = $_POST['preferred_room_id'] ?? null;

    // Auto-Support: Calculate Priority based on Region
    $priority_score = $PRIORITY_ZONES[$address] ?? 0;

    try {
        $conn->beginTransaction();

        // 1. Fill Personal Information (Update Student table)
        $stmt_stu = $conn->prepare("UPDATE Student SET phone = ?, year = ?, address = ? WHERE student_id = ?");
        $stmt_stu->execute([$phone, $year, $address, $student_id]);

        // Validate Room ID exists if provided
        if($preferred_room_id) {
            $check_room = $conn->prepare("SELECT room_id FROM room WHERE room_id = ?");
            $check_room->execute([$preferred_room_id]);
            if($check_room->rowCount() == 0) $preferred_room_id = null;
        }

        // 2. Submit Hostel Form with preferred room
        $stmt_form = $conn->prepare("INSERT INTO Hostel_Form (student_id, hostel_id, priority_score, status, preferred_room_id) VALUES (?, ?, ?, 'Pending', ?)");
        $stmt_form->execute([$student_id, $hostel_id, $priority_score, $preferred_room_id]);

        $conn->commit();
        header("Location: dashboard.php");
        exit();

    } catch(Exception $e) {
        $conn->rollBack();
        die("System Error: " . $e->getMessage());
    }
}
?>