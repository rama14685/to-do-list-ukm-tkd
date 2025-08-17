<?php
header('Content-Type: application/json');
include '../db_connect.php';

// Mengambil semua kegiatan yang sudah ditandai selesai, diurutkan dari yang terbaru
$sql = "SELECT activity_title, due_date 
        FROM activities 
        WHERE is_completed = TRUE 
        ORDER BY due_date DESC";

$result = $conn->query($sql);
$recap = [];
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $recap[] = $row;
    }
}
echo json_encode($recap);
$conn->close();
?>