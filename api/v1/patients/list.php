<?php
require_once __DIR__ . '/../../config/headers.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../classes/Patient.php';

// DB Connection
$db = (new Database())->connect();
$patient = new Patient($db);

// Fetch all patients
$data = $patient->getAll();

// Response
if (!empty($data)) {
    echo json_encode([
        "status" => "success",
        "count" => count($data),
        "data" => $data
    ]);
} else {
    echo json_encode([
        "status" => "success",
        "count" => 0,
        "message" => "No patients found",
        "data" => []
    ]);
}
?>
