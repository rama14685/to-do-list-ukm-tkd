<?php
include '../db_connect.php';

$data = json_decode(file_get_contents('php://input'), true);
$id = $data['id'];

if (!empty($id)) {
    $stmt = $conn->prepare("DELETE FROM activities WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        // Sub-tugas akan terhapus otomatis karena 'ON DELETE CASCADE' di database
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus kegiatan.']);
    }
    $stmt->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'ID tidak valid.']);
}

$conn->close();
?>