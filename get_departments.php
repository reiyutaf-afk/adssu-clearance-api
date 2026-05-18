<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
require_once "db.php";

$result = $conn->query("SELECT name FROM departments ORDER BY name");
$departments = [];
while ($row = $result->fetch_assoc()) {
    $departments[] = $row["name"];
}
echo json_encode(["success" => true, "data" => $departments]);
