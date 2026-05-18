<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
require_once "db.php";

$year = $_GET["year"] ?? "All";

if ($year !== "All") {
    $stmt = $conn->prepare(
        "SELECT COUNT(*) AS total,
                SUM(c.status='Cleared') AS cleared,
                SUM(c.status='Pending') AS pending,
                SUM(c.status='Not Cleared') AS rejected
         FROM clearance c
         JOIN students s ON c.student_id = s.student_id
         WHERE s.year_level = ?"
    );
    $stmt->bind_param("s", $year);
} else {
    $stmt = $conn->prepare(
        "SELECT COUNT(*) AS total,
                SUM(status='Cleared') AS cleared,
                SUM(status='Pending') AS pending,
                SUM(status='Not Cleared') AS rejected
         FROM clearance"
    );
}

$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
echo json_encode(["success" => true, "data" => $row]);
