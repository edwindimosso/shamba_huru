<?php
// Database connection settings
$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "shamba_huru";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    error_log("Database connection failed: " . $conn->connect_error);
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Database connection failed: " . $conn->connect_error]);
    exit();
}

// Get JSON data from POST request
$input = file_get_contents('php://input');
$data = json_decode($input, true);

// Log received input for debugging
error_log("Received JSON: " . $input);

// Validate JSON data
if (json_last_error() !== JSON_ERROR_NONE || !isset($data['status'])) {
    error_log("Invalid JSON or missing status: " . json_last_error_msg());
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Invalid or missing status"]);
    exit();
}

$moistureStatus = $data['status'];

// Validate status value
$validStatuses = ['Low', 'Normal', 'High'];
if (!in_array($moistureStatus, $validStatuses)) {
    error_log("Invalid status value received: " . $moistureStatus);
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Invalid status value: " . $moistureStatus]);
    exit();
}

// Update the single row in sensor_data, or insert if it doesn't exist
$sql = "INSERT INTO sensor_data (id, moisture_status) VALUES (1, ?) ON DUPLICATE KEY UPDATE moisture_status = ?";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    error_log("Prepare failed: " . $conn->error);
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Prepare failed: " . $conn->error]);
    exit();
}

$stmt->bind_param("ss", $moistureStatus, $moistureStatus);
if ($stmt->execute()) {
    error_log("Successfully updated moisture_status to: " . $moistureStatus);
    echo json_encode(["status" => "success", "message" => "Moisture status updated", "moistureStatus" => $moistureStatus]);
} else {
    error_log("Update failed: " . $stmt->error);
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Update failed: " . $stmt->error]);
}

$stmt->close();
$conn->close();
?>