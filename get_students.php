<?php
include 'db_connect.php';

$class = $_GET['class_name'];

$sql = "SELECT reg_no, name FROM students WHERE class = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $class);
$stmt->execute();
$result = $stmt->get_result();

$students = [];
while($row = $result->fetch_assoc()) {
  $students[] = $row;
}
echo json_encode($students);
?>
