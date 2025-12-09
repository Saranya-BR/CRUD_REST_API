<?php
require_once __DIR__ . '/../config/headers.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../classes/Patient.php';

// Database connection
$db = (new Database())->connect();
if (!is_object($db)) {
    echo json_encode($db);
    exit;
}

$patient = new Patient($db);

// Get HTTP method
$method = $_SERVER['REQUEST_METHOD'];

// Extract request URI and remove query string
$requestUri = strtok($_SERVER['REQUEST_URI'], '?');
$requestUri = trim($requestUri, '/');

// Break URI into segments
$segments = explode('/', $requestUri);

// Find "api" folder in URI
$apiIndex = array_search('api', $segments);
$route = array_slice($segments, $apiIndex + 2); // Skip "api/v1/"
$path = strtolower($route[0] ?? '');
$id   = isset($route[1]) ? intval($route[1]) : null;

// ---------- ROUTER ----------
switch ($method) {

    case "GET":
        if ($path === "patients") {
            if ($id) {
                $_GET['id'] = $id;
                require __DIR__ . "/patients/view.php";
            } else {
                require __DIR__ . "/patients/list.php";
            }
        } else {
            http_response_code(404);
            echo json_encode([
                "success" => false,
                "error" => "Invalid GET Route",
                "received_path" => implode('/', $route)
            ]);
        }
        break;

    case "POST":
        if ($path === "patients") {
            require __DIR__ . "/patients/create.php";
        } else {
            http_response_code(404);
            echo json_encode([
                "success" => false,
                "error" => "Invalid POST Route",
                "received_path" => implode('/', $route)
            ]);
        }
        break;

    case "PUT":
        if ($path === "patients" && $id) {
            $_GET['id'] = $id; // pass ID to update.php
            require __DIR__ . "/patients/update.php";
        } else {
            http_response_code(404);
            echo json_encode([
                "success" => false,
                "error" => "Invalid PUT Route",
                "received_path" => implode('/', $route)
            ]);
        }
        break;

    case "DELETE":
        if ($path === "patients" && $id) {
            $_GET['id'] = $id; // pass ID to delete.php
            require __DIR__ . "/patients/delete.php";
        } else {
            http_response_code(404);
            echo json_encode([
                "success" => false,
                "error" => "Invalid DELETE Route",
                "received_path" => implode('/', $route)
            ]);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode([
            "success" => false,
            "error" => "Invalid HTTP Method"
        ]);
}
?>
