<?php
include 'db_connect.php';

$reg_no = $_GET['regNo']; // Assuming you're passing 'regNo' in the URL

$sql = "DELETE FROM students WHERE reg_no = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $reg_no);

if ($stmt->execute()) {
    echo "Student removed successfully!";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
