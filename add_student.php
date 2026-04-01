<?php
include 'db_connect.php';

$data = json_decode(file_get_contents("php://input"), true);

$class = $data['class'];
$regNo = $data['regNo'];
$name = $data['name'];
$dob = $data['dob'];
$bloodGroup = $data['bloodGroup'];
$parent = $data['parent'];
$contact = $data['contact'];
$community = $data['community'];
$religion = $data['religion'];
$address = $data['address'];

$sql = "INSERT INTO students (class, reg_no, name, dob, blood_group, parent, contact, community, religion, address) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssssssss", $class, $regNo, $name, $dob, $bloodGroup, $parent, $contact, $community, $religion, $address);

if ($stmt->execute()) {
    echo "Student added successfully!";
} else {
    echo "Error: " . $stmt->error;
}
?>
