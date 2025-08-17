<?php
include '../db_connect.php';

$data = json_decode(file_get_contents('php://input'), true);
$id = $data['id'];
$is_completed = $data['is_completed'] ? 1 : 0; // Konversi boolean ke integer (0 atau 1)

$stmt = $conn->prepare("UPDATE tasks SET is_completed = ? WHERE id = ?");
$stmt->bind_param("ii", $is_completed, $id);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Gagal update status']);
}
$stmt->close();
$conn->close();
?>