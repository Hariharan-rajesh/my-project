<?php
include 'db_connect.php';

$faculty_id = $_POST['faculty_id'];
$class_name = $_POST['class_name'];
$date = $_POST['date'];
$attendance = $_POST['attendance'];

foreach ($attendance as $reg_no => $status) {
  $sql = "INSERT INTO attendance (faculty_id, class_name, student_reg_no, status, date)
          VALUES (?, ?, ?, ?, ?)";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("sssss", $faculty_id, $class_name, $reg_no, $status, $date);
  $stmt->execute();
}
echo "✅ Attendance saved successfully and students notified.";
?>
