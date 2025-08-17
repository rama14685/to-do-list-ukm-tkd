<?php
include '../db_connect.php';

$data = json_decode(file_get_contents('php://input'), true);
$activity_ids_ordered = $data['order'];

if (!empty($activity_ids_ordered)) {
    // Menggunakan transaction untuk memastikan semua query berhasil
    $conn->begin_transaction();
    try {
        $stmt = $conn->prepare("UPDATE activities SET activity_order = ? WHERE id = ?");

        foreach ($activity_ids_ordered as $index => $id) {
            $stmt->bind_param("ii", $index, $id);
            $stmt->execute();
        }
        $stmt->close();
        
        $conn->commit();
        echo json_encode(['status' => 'success']);
    } catch (mysqli_sql_exception $exception) {
        $conn->rollback();
        echo json_encode(['status' => 'error', 'message' => $exception->getMessage()]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Tidak ada data urutan yang diterima.']);
}

$conn->close();
?>