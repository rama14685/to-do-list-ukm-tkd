<?php
header('Content-Type: application/json');
include '../db_connect.php';

// Menambahkan "WHERE a.is_completed = FALSE"
$sql = "SELECT 
            a.id, a.activity_title, a.due_date,
            COUNT(st.id) AS total_subtasks,
            SUM(CASE WHEN st.is_completed = 1 THEN 1 ELSE 0 END) AS completed_subtasks
        FROM activities a
        LEFT JOIN sub_tasks st ON a.id = st.activity_id
        WHERE a.is_completed = FALSE
        GROUP BY a.id, a.activity_title, a.due_date, a.activity_order
        ORDER BY a.activity_order ASC";

$result = $conn->query($sql);
$activities = [];
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $row['completed_subtasks'] = $row['completed_subtasks'] ?? 0;
        $activities[] = $row;
    }
}
echo json_encode($activities);
$conn->close();
?>