<?php
/**
 * Student Deletion Utility with Room Management
 * This file contains reusable functions for safe student deletion
 */

/**
 * Safely delete a student and update room availability
 * @param PDO $conn Database connection
 * @param int $student_id Student ID to delete
 * @return array Result with success status and message
 */
function deleteStudentWithRoomManagement($conn, $student_id) {
    try {
        // Start transaction for data integrity
        $conn->beginTransaction();
        
        // 1. Get student's current room assignment before deletion
        $stmt = $conn->prepare("SELECT room_id, name FROM student WHERE student_id = ?");
        $stmt->execute([$student_id]);
        $student = $stmt->fetch();
        
        if(!$student) {
            throw new Exception("Student not found.");
        }
        
        $room_id = $student['room_id'];
        $student_name = $student['name'];
        
        // 2. If student has a room assigned, update the room
        $room_updated = false;
        if($room_id) {
            // Update room: increase available beds
            $update_room = $conn->prepare("UPDATE room SET available_beds = available_beds + 1 WHERE room_id = ?");
            $update_room->execute([$room_id]);
            
            // Verify room update
            if($update_room->rowCount() == 0) {
                throw new Exception("Failed to update room availability.");
            }
            
            // Check if room becomes fully available
            $check_room = $conn->prepare("SELECT capacity, available_beds FROM room WHERE room_id = ?");
            $check_room->execute([$room_id]);
            $room_info = $check_room->fetch();
            
            if($room_info && $room_info['available_beds'] >= $room_info['capacity']) {
                // Room is now fully available
                $room_updated = true;
            }
        }
        
        // 3. Delete any hostel applications for this student
        $delete_applications = $conn->prepare("DELETE FROM hostel_form WHERE student_id = ?");
        $delete_applications->execute([$student_id]);
        $applications_deleted = $delete_applications->rowCount();
        
        // 4. Delete the student record
        $delete_student = $conn->prepare("DELETE FROM student WHERE student_id = ?");
        $delete_student->execute([$student_id]);
        
        if($delete_student->rowCount() == 0) {
            throw new Exception("Failed to delete student record.");
        }
        
        // Commit transaction
        $conn->commit();
        
        // Prepare success message
        $message = "Student '$student_name' deleted successfully.";
        if($room_id) {
            $message .= " Room has been vacated and is now available.";
        }
        if($applications_deleted > 0) {
            $message .= " $applications_deleted application(s) removed.";
        }
        
        return [
            'success' => true,
            'message' => $message,
            'data' => [
                'student_name' => $student_name,
                'room_id' => $room_id,
                'room_updated' => $room_updated,
                'applications_deleted' => $applications_deleted
            ]
        ];
        
    } catch(PDOException $e) {
        // Rollback transaction on error
        $conn->rollback();
        return [
            'success' => false,
            'message' => "Database error: " . $e->getMessage()
        ];
        
    } catch(Exception $e) {
        // Rollback transaction on error
        $conn->rollback();
        return [
            'success' => false,
            'message' => $e->getMessage()
        ];
    }
}

/**
 * Get student details with room information
 * @param PDO $conn Database connection
 * @param int $student_id Student ID
 * @return array Student details or null if not found
 */
function getStudentDetails($conn, $student_id) {
    $stmt = $conn->prepare("SELECT s.*, r.room_number, r.capacity, r.available_beds 
                           FROM student s 
                           LEFT JOIN room r ON s.room_id = r.room_id 
                           WHERE s.student_id = ?");
    $stmt->execute([$student_id]);
    return $stmt->fetch();
}

/**
 * Update room availability directly
 * @param PDO $conn Database connection
 * @param int $room_id Room ID
 * @param int $change Change in available beds (+1 or -1)
 * @return bool Success status
 */
function updateRoomAvailability($conn, $room_id, $change) {
    try {
        $stmt = $conn->prepare("UPDATE room SET available_beds = available_beds + ? WHERE room_id = ?");
        $stmt->execute([$change, $room_id]);
        return $stmt->rowCount() > 0;
    } catch(PDOException $e) {
        return false;
    }
}

/**
 * Check if room is fully available
 * @param PDO $conn Database connection
 * @param int $room_id Room ID
 * @return bool True if room is fully available
 */
function isRoomFullyAvailable($conn, $room_id) {
    $stmt = $conn->prepare("SELECT capacity, available_beds FROM room WHERE room_id = ?");
    $stmt->execute([$room_id]);
    $room = $stmt->fetch();
    
    return $room && $room['available_beds'] >= $room['capacity'];
}
?>
