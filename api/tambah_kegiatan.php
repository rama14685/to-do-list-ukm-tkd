<?php
include '../db_connect.php';

$data = json_decode(file_get_contents('php://input'), true);
$title = $data['activity_title'];
$due_date = $data['due_date'];

if (!empty($title) && !empty($due_date)) {
    // Menentukan urutan untuk kegiatan baru (diletakkan di paling bawah)
    $order_result = $conn->query("SELECT MAX(activity_order) as max_order FROM activities");
    $max_order = $order_result->fetch_assoc()['max_order'];
    $new_order = ($max_order === null) ? 0 : $max_order + 1;

    $stmt = $conn->prepare("INSERT INTO activities (activity_title, due_date, activity_order) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $title, $due_date, $new_order);
    
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'id' => $conn->insert_id]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan kegiatan.']);
    }
    $stmt->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Judul dan tanggal tidak boleh kosong.']);
}

$conn->close();
?>