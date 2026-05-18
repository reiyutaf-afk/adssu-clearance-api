<?php
// Railway injects these as environment variables.
// Fallback values are your InfinityFree credentials (used as defaults).
$host   = getenv("DB_HOST")     ?: "sql111.infinityfree.com";
$user   = getenv("DB_USER")     ?: "if0_41905032";
$pass   = getenv("DB_PASS")     ?: "Adssu2026";
$dbname = getenv("DB_NAME")     ?: "if0_41905032_adssu_clearance";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    http_response_code(500);
    die(json_encode(["success" => false, "error" => "DB connection failed: " . $conn->connect_error]));
}
$conn->set_charset("utf8mb4");
