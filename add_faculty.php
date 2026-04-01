<?php
header("Content-Type: application/json");
include 'db_connect.php';

// Check if database connection failed
if (!$conn) {
    echo json_encode(["success" => false, "error" => "Database connection failed"]);
    exit;
}

// Get JSON input
$input = file_get_contents("php://input");
$data = json_decode($input, true);

// Check if JSON decoding failed
if (!$data) {
    echo json_encode(["success" => false, "error" => "Invalid JSON input"]);
    exit;
}

// Extract values from received JSON
$facultyId = isset($data['facultyId']) ? $data['facultyId'] : null;
$name = isset($data['name']) ? $data['name'] : null;
$dob = isset($data['dob']) ? $data['dob'] : null;
$qualification = isset($data['qualification']) ? $data['qualification'] : null;
$address = isset($data['address']) ? $data['address'] : null;
$contact = isset($data['contact']) ? $data['contact'] : null;
$class = isset($data['class']) ? $data['class'] : null;

// Check for missing fields
if (!$facultyId || !$name || !$dob || !$qualification || !$address || !$contact || !$class) {
    echo json_encode(["success" => false, "error" => "Missing required fields"]);
    exit;
}

// Prepare SQL statement
$sql = "INSERT INTO faculty (faculty_id, name, dob, qualification, address, contact,class) 
        VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode(["success" => false, "error" => "SQL Prepare Error: " . $conn->error]);
    exit;
}

$stmt->bind_param("sssssss", $facultyId, $name, $dob, $qualification, $address, $contact, $class);

if ($stmt->execute()) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "error" => "Database Error: " . $stmt->error]);
}

// Close connection
$stmt->close();
$conn->close();
?>
