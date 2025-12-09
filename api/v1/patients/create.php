<?php
require_once __DIR__ . '/../../config/headers.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../classes/Patient.php';

// DB connection
$db = (new Database())->connect();
$patient = new Patient($db);

// Read JSON input
$raw = file_get_contents("php://input");
$data = json_decode($raw);

// Check if valid JSON
if (!$data) {
    echo json_encode([
        "error" => "Invalid JSON format",
        "received" => $raw
    ]);
    exit;
}

// Field validation
if (empty($data->name) || empty($data->age) || empty($data->phone)) {
    echo json_encode([
        "error" => "Missing required fields",
        "required" => ["name", "age", "phone"],
        "received" => $data
    ]);
    exit;
}

// Create patient using model
$result = $patient->create($data->name, $data->age, $data->phone);

// Final response
if (!empty($result["success"])) {
    echo json_encode([
        "status" => "success",
        "message" => "Patient created successfully",
        "patient_id" => $result["patient_id"]
    ]);
} else {
    echo json_encode([
        "status" => "failed",
        "error" => "Patient creation failed",
        "details" => $result["error"] ?? "Unknown error"
    ]);
}
?>
