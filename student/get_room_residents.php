<?php
session_start();
include('../config/db_connect.php');

header('Content-Type: application/json');

if(!isset($_SESSION['auth_user'])) {
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

$room_id = $_GET['room_id'] ?? null;

if(!$room_id) {
    echo json_encode(['error' => 'No room_id provided']);
    exit();
}

// Fetch room info
$room_stmt = $conn->prepare("SELECT room_number, floor, capacity, available_beds FROM room WHERE room_id = ?");
$room_stmt->execute([$room_id]);
$room = $room_stmt->fetch();

if(!$room) {
    echo json_encode(['error' => 'Room not found']);
    exit();
}

// Fetch current residents
$res_stmt = $conn->prepare("SELECT name, year, address FROM student WHERE room_id = ?");
$res_stmt->execute([$room_id]);
$residents = $res_stmt->fetchAll();

echo json_encode([
    'room' => $room,
    'residents' => $residents
]);
?>
