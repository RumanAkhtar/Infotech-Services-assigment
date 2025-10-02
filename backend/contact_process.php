<?php
// ---------------------------
// Debug mode (disable in production)
// ---------------------------
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ---------------------------
// Database connection
// ---------------------------
$servername = "localhost";
$username   = "root"; 
$password   = "";     
$dbname     = "resume_services"; 

// Always return JSON
header('Content-Type: application/json');

// Enable CORS (optional, useful if frontend runs on 127.0.0.1:5500 and backend on localhost)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// Preflight request handling
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$conn = new mysqli($servername, $username, $password, $dbname);

// ---------------------------
// Check connection
// ---------------------------
if ($conn->connect_error) {
    echo json_encode([
        "status" => "error",
        "message" => "Database connection failed."
    ]);
    exit;
}

// ---------------------------
// Handle POST request
// ---------------------------
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name           = trim($_POST['name'] ?? '');
    $contact_number = trim($_POST['contact'] ?? '');
    $message        = trim($_POST['message'] ?? '');

    // Validation
    if (empty($name) || empty($contact_number) || empty($message)) {
        echo json_encode([
            "status" => "error",
            "message" => "⚠️ All fields are required!"
        ]);
        exit;
    }

    // Use prepared statements (SQL injection safe)
    $stmt = $conn->prepare("INSERT INTO contacts (name, contact_number, message) VALUES (?, ?, ?)");
    if (!$stmt) {
        echo json_encode([
            "status" => "error",
            "message" => "Database prepare failed: " . $conn->error
        ]);
        exit;
    }

    $stmt->bind_param("sss", $name, $contact_number, $message);

    if ($stmt->execute()) {
        echo json_encode([
            "status" => "success",
            "message" => "✅ Message stored successfully!"
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Database error: " . $stmt->error
        ]);
    }

    $stmt->close();
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid request method."
    ]);
}

$conn->close();
?>
