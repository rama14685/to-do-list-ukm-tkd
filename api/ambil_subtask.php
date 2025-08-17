<?php
header('Content-Type: application/json');
include '../db_connect.php';

$activity_id = $_GET['activity_id'] ?? null;

if ($activity_id) {
    $stmt = $conn->prepare("SELECT id, sub_task_text, is_completed FROM sub_tasks WHERE activity_id = ? ORDER BY id ASC");
    $stmt->bind_param("i", $activity_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $sub_tasks = [];
    while ($row = $result->fetch_assoc()) {
        $row['is_completed'] = (bool)$row['is_completed'];
        $sub_tasks[] = $row;
    }

    echo json_encode($sub_tasks);
    $stmt->close();
} else {
    echo json_encode([]); // Kirim array kosong jika tidak ada ID
}
$conn->close();
?>