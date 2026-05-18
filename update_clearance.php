<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
require_once "db.php";

$id      = $_POST["id"]      ?? "";
$status  = $_POST["status"]  ?? "";
$remarks = $_POST["remarks"] ?? "";

if (!$id || !$status) {
    echo json_encode(["success" => false, "error" => "Missing parameters"]);
    exit;
}

$stmt = $conn->prepare("UPDATE clearance SET status=?, remarks=?, updated_at=NOW() WHERE id=?");
$stmt->bind_param("ssi", $status, $remarks, $id);

if ($stmt->execute()) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "error" => $conn->error]);
}
