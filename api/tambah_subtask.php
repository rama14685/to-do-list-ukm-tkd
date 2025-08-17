<?php
include '../db_connect.php';

$data = json_decode(file_get_contents('php://input'), true);
$activity_id = $data['activity_id'];
$text = $data['sub_task_text'];

if (!empty($activity_id) && !empty($text)) {
    $stmt = $conn->prepare("INSERT INTO sub_tasks (activity_id, sub_task_text) VALUES (?, ?)");
    $stmt->bind_param("is", $activity_id, $text);
    
    if($stmt->execute()) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal menambah sub-tugas.']);
    }
    $stmt->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Data tidak lengkap.']);
}

$conn->close();
?>