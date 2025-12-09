<?php
require_once __DIR__ . '/../../config/headers.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../classes/Patient.php';

// Connect DB
$db = (new Database())->connect();
$patient = new Patient($db);

// Read Input
$raw = file_get_contents("php://input");
$data = json_decode($raw);

// Allow ID from body or query
$id = intval($data->id ?? ($_GET['id'] ?? 0));

// Validate ID
if ($id <= 0) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Valid ID required"]);
    exit;
}

// Check if patient exists
$existing = $patient->getSingle($id);
if (!$existing) {
    http_response_code(404);
    echo json_encode(["status" => "error", "message" => "Patient not found"]);
    exit;
}

// Use existing values if fields missing
$name  = $data->name  ?? $existing['name'];
$age   = $data->age   ?? $existing['age'];
$phone = $data->phone ?? $existing['phone'];

// Validate types
if (!is_numeric($age)) {
    echo json_encode([
        "status" => "error",
        "message" => "Age must be a number"
    ]);
    exit;
}

// Update patient
$result = $patient->update($id, $name, $age, $phone);

// Response
if ($result["success"]) {
    http_response_code(200);

    $updated = $patient->getSingle($id);

    echo json_encode([
        "status" => "success",
        "message" => "Patient updated successfully",
        "affected_rows" => $result["affected_rows"],
        "data" => $updated
    ]);

} else {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Update failed",
        "details" => $result["error"]
    ]);
}
?>
