<?php
$servername = "localhost"; // Change if needed
$username = "root"; // Replace with your DB username
$password = "123456"; // Your DB password (leave empty if no password)
$database = "student_faculty_db"; // Your actual DB name

$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die(json_encode(["success" => false, "error" => "Database connection failed: " . $conn->connect_error]));
}
?>
