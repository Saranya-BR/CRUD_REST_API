<?php
require_once __DIR__ . '/../../config/headers.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../classes/Patient.php';

// DB Connection
$db = (new Database())->connect();
$patient = new Patient($db);

// Get ID from query
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Validate ID
if ($id <= 0) {
    echo json_encode([
        "status" => "error",
        "error" => "Invalid or missing ID",
        "received_id" => $id
    ]);
    exit;
}

// Attempt delete
$result = $patient->delete($id);

// Response handling
if (!empty($result["success"])) {

    if (!empty($result["affected_rows"])) {
        echo json_encode([
            "status" => "success",
            "message" => "Patient deleted successfully",
            "affected_rows" => $result["affected_rows"]
        ]);
    } else {
        echo json_encode([
            "status" => "warning",
            "message" => "No record deleted (ID may not exist)",
            "id" => $id
        ]);
    }

} else {
    echo json_encode([
        "status" => "error",
        "message" => "Delete failed",
        "details" => $result["error"] ?? "Unknown error"
    ]);
}
?>
