<?php
include '../db_connect.php';

$data = json_decode(file_get_contents('php://input'), true);
$id = $data['id'];
$is_completed = $data['is_completed'] ? 1 : 0;
$activity_completed_status = false;

if (isset($id)) {
    // Langkah 1: Update sub-tugas seperti biasa
    $stmt = $conn->prepare("UPDATE sub_tasks SET is_completed = ? WHERE id = ?");
    $stmt->bind_param("ii", $is_completed, $id);
    $stmt->execute();
    $stmt->close();

    // Langkah 2: Ambil ID kegiatan induk dari sub-tugas yang baru diupdate
    $stmt = $conn->prepare("SELECT activity_id FROM sub_tasks WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $activity_id = $row['activity_id'];
    $stmt->close();

    // Langkah 3: Cek status semua sub-tugas untuk kegiatan induk tersebut
    if ($activity_id) {
        $stmt = $conn->prepare("SELECT COUNT(*) as total, SUM(is_completed) as completed FROM sub_tasks WHERE activity_id = ?");
        $stmt->bind_param("i", $activity_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $status_row = $result->fetch_assoc();

        // Jika jumlah total sama dengan jumlah yang selesai (dan total > 0), update kegiatan induk
        if ($status_row['total'] > 0 && $status_row['total'] == $status_row['completed']) {
            $update_stmt = $conn->prepare("UPDATE activities SET is_completed = TRUE WHERE id = ?");
            $update_stmt->bind_param("i", $activity_id);
            $update_stmt->execute();
            $update_stmt->close();
            $activity_completed_status = true;
        }
    }

    echo json_encode(['status' => 'success', 'activity_completed' => $activity_completed_status]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'ID sub-tugas tidak ada.']);
}

$conn->close();
?>