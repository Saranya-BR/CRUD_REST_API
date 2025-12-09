<?php
// Allow all domains (you can restrict later)
header("Access-Control-Allow-Origin: *");

// Allowed HTTP methods
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");

// Allowed request headers
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

// Response type
header("Content-Type: application/json; charset=UTF-8");

// Handle preflight requests
if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(200);
    exit;
}
?>
