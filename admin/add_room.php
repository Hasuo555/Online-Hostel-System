<?php
session_start();
include('../config/db_connect.php');

if(isset($_POST['add_room_btn'])) {
    $room_number = trim($_POST['room_number']);
    $floor = (int)$_POST['floor'];
    $capacity = (int)$_POST['capacity'];
    $hostel_id = 1; 

    // 1. Validation: Check if Room Number is purely numeric
    if(!ctype_digit($room_number)) {
        $_SESSION['status'] = "Room number must contain only numbers!";
        $_SESSION['status_code'] = "error";
        header("Location: manage_rooms.php");
        exit();
    }

    // 2. Validation: Enforce Constraints (Floor <= 4, Capacity <= 3)
    if($floor > 4 || $floor < 1) {
        $_SESSION['status'] = "Floor must be between 1 and 4!";
        $_SESSION['status_code'] = "error";
        header("Location: manage_rooms.php");
        exit();
    }

    if($capacity > 3 || $capacity < 1) {
        $_SESSION['status'] = "Bed capacity must be between 1 and 3!";
        $_SESSION['status_code'] = "error";
        header("Location: manage_rooms.php");
        exit();
    }

    // 3. Validation: Check if this room already exists on this floor
    $check_stmt = $conn->prepare("SELECT room_id FROM room WHERE room_number = ? AND floor = ?");
    $check_stmt->execute([$room_number, $floor]);

    if($check_stmt->rowCount() > 0) {
        $_SESSION['status'] = "Room $room_number already exists on Floor $floor!";
        $_SESSION['status_code'] = "error";
    } else {
        try {
            // available_beds is set to $capacity initially
            $query = "INSERT INTO room (room_number, floor, capacity, available_beds, hostel_id) 
                      VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($query);
            
            if($stmt->execute([$room_number, $floor, $capacity, $capacity, $hostel_id])) {
                $_SESSION['status'] = "Room added successfully!";
                $_SESSION['status_code'] = "success";
            }
        } catch(PDOException $e) {
            $_SESSION['status'] = "Database Error: " . $e->getMessage();
            $_SESSION['status_code'] = "error";
        }
    }
    
    header("Location: manage_rooms.php");
    exit();
}
?>