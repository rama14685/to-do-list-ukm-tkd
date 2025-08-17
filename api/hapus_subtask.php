<?php
include '../db_connect.php';

$data = json_decode(file_get_contents('php://input'), true);
$id = $data['id'];

if (!empty($id)) {
    $stmt = $conn->prepare("DELETE FROM sub_tasks WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if($stmt->execute()) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus sub-tugas.']);
    }
    $stmt->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'ID sub-tugas tidak ada.']);
}

$conn->close();
?>