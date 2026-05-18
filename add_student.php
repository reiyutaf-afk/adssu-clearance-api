<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
require_once "db.php";

$sid      = $_POST["student_id"] ?? "";
$name     = $_POST["name"]       ?? "";
$course   = $_POST["course"]     ?? "";
$year     = $_POST["year_level"] ?? "";
$password = $_POST["password"]   ?? "";

if (!$sid || !$name || !$course || !$year || !$password) {
    echo json_encode(["success" => false, "error" => "All fields are required"]);
    exit;
}

// Check duplicate
$check = $conn->prepare("SELECT COUNT(*) FROM students WHERE student_id = ?");
$check->bind_param("s", $sid);
$check->execute();
$check->bind_result($count);
$check->fetch();
$check->close();

if ($count > 0) {
    echo json_encode(["success" => false, "error" => "Student ID already exists"]);
    exit;
}

// Hash password using bcrypt (cost 10)
$hashed = password_hash($password, PASSWORD_BCRYPT, ["cost" => 10]);

$stmt = $conn->prepare(
    "INSERT INTO students (student_id, name, course, year_level, password) VALUES (?, ?, ?, ?, ?)"
);
$stmt->bind_param("sssss", $sid, $name, $course, $year, $hashed);

if ($stmt->execute()) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "error" => $conn->error]);
}
