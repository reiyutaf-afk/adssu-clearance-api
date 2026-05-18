<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
require_once "db.php";

$username = $_POST["username"] ?? "";
$password = $_POST["password"] ?? "";

if (!$username || !$password) {
    echo json_encode(["success" => false, "error" => "Missing credentials"]);
    exit;
}

// Fetch the stored (hashed) password for this username
$stmt = $conn->prepare("SELECT id, username, password FROM admin WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    // Verify against bcrypt hash; also accepts plain-text passwords for
    // legacy rows that haven't been re-hashed yet (first-time migration).
    $passwordMatches = password_verify($password, $row["password"])
                    || $row["password"] === $password; // legacy fallback

    if ($passwordMatches) {
        // If the stored password was plain-text, upgrade it now
        if ($row["password"] === $password) {
            $newHash = password_hash($password, PASSWORD_BCRYPT, ["cost" => 10]);
            $upd = $conn->prepare("UPDATE admin SET password = ? WHERE id = ?");
            $upd->bind_param("si", $newHash, $row["id"]);
            $upd->execute();
        }
        echo json_encode(["success" => true, "username" => $row["username"]]);
    } else {
        echo json_encode(["success" => false, "error" => "Invalid credentials"]);
    }
} else {
    echo json_encode(["success" => false, "error" => "Invalid credentials"]);
}
