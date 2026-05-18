<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
require_once "db.php";

$year   = $_GET["year"]   ?? "All";
$search = $_GET["search"] ?? "";

$where  = [];
$params = [];
$types  = "";

$sql = "SELECT student_id, name, course, year_level FROM students";

if ($search !== "") {
    $where[] = "(student_id LIKE ? OR name LIKE ?)";
    $s = "%$search%";
    $params[] = $s; $params[] = $s;
    $types .= "ss";
}
if ($year !== "All") {
    $where[] = "year_level = ?";
    $params[] = $year;
    $types .= "s";
}

if ($where) $sql .= " WHERE " . implode(" AND ", $where);
$sql .= " ORDER BY year_level, name";

$stmt = $conn->prepare($sql);
if ($types) $stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

$rows = [];
while ($row = $result->fetch_assoc()) $rows[] = $row;
echo json_encode(["success" => true, "data" => $rows]);
