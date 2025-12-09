<?php
require_once __DIR__ . '/../../config/headers.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../classes/Patient.php';

// DB connect
$db = (new Database())->connect();
$patient = new Patient($db);

// Validate ID
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => "Invalid patient ID"
    ]);
    exit;
}

// Fetch patient
$data = $patient->getSingle($id);

if ($data) {
    http_response_code(200);
    echo json_encode([
        "status" => "success",
        "data" => $data
    ]);
} else {
    http_response_code(404);
    echo json_encode([
        "status" => "error",
        "message" => "Patient not found"
    ]);
}
?>
