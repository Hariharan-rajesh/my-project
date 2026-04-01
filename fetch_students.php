<?php
include 'db_connect.php';

$class = $_GET['class'];
$sql = "SELECT * FROM students WHERE class=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $class);
$stmt->execute();
$result = $stmt->get_result();

$students = [];
while ($row = $result->fetch_assoc()) {
    $students[] = $row;
}

echo json_encode($students);
?>
