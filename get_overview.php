<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
require_once "db.php";

$year = $_GET["year"] ?? "All";

$sql = "SELECT s.student_id, s.name, s.course, s.year_level,
               COUNT(c.id) AS total_depts,
               SUM(c.status = 'Cleared') AS cleared,
               SUM(c.status = 'Pending') AS pending,
               SUM(c.status = 'Not Cleared') AS rejected,
               CASE
                   WHEN COUNT(c.id) = 0                          THEN 'No Request'
                   WHEN SUM(c.status='Cleared') = COUNT(c.id)   THEN 'Fully Cleared'
                   WHEN SUM(c.status='Not Cleared') > 0          THEN 'Has Issue'
                   ELSE 'In Progress'
               END AS overall
        FROM students s
        LEFT JOIN clearance c ON s.student_id = c.student_id";

if ($year !== "All") {
    $stmt = $conn->prepare($sql . " WHERE s.year_level = ? GROUP BY s.student_id, s.name, s.course, s.year_level ORDER BY s.year_level, s.name");
    $stmt->bind_param("s", $year);
} else {
    $stmt = $conn->prepare($sql . " GROUP BY s.student_id, s.name, s.course, s.year_level ORDER BY s.year_level, s.name");
}

$stmt->execute();
$result = $stmt->get_result();
$rows = [];
while ($row = $result->fetch_assoc()) $rows[] = $row;
echo json_encode(["success" => true, "data" => $rows]);
