<?php
header("Content-Type: application/json");
echo json_encode([
    "service" => "ADSSU Clearance API",
    "status"  => "running",
    "version" => "1.0"
]);
