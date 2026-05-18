<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
require_once "db.php";

$search = $_GET["search"] ?? "";
$dept   = $_GET["dept"]   ?? "All Departments";
$year   = $_GET["year"]   ?? "All";

$where  = [];
$params = [];
$types  = "";

$sql = "SELECT c.id, s.student_id, s.name, s.course, s.year_level,
               d.name AS department, c.status, c.remarks, c.updated_at
        FROM clearance c
        JOIN students s ON c.student_id = s.student_id
        JOIN departments d ON c.department_id = d.id";

if ($search !== "") {
    $where[] = "(s.student_id LIKE ? OR s.name LIKE ?)";
    $s = "%$search%";
    $params[] = $s; $params[] = $s;
    $types .= "ss";
}
if ($dept !== "All Departments" && $dept !== "") {
    $where[] = "d.name = ?";
    $params[] = $dept;
    $types .= "s";
}
if ($year !== "All") {
    $where[] = "s.year_level = ?";
    $params[] = $year;
    $types .= "s";
}

if ($where) $sql .= " WHERE " . implode(" AND ", $where);
$sql .= " ORDER BY s.name, d.name";

$stmt = $conn->prepare($sql);
if ($types) $stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

$rows = [];
while ($row = $result->fetch_assoc()) $rows[] = $row;
echo json_encode(["success" => true, "data" => $rows]);
