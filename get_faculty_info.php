<?php
session_start();
include 'db_connect.php';

$faculty_id = $_SESSION['faculty_id'];

$query = "SELECT name, id, qualification, class FROM faculty WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $faculty_id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

echo json_encode([
  'name' => $data['name'],
  'id' => $data['id'],
  'qualification' => $data['qualification'],
  'class_name' => $data['class']
]);
?>
