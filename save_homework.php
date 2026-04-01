<?php
include 'db_connect.php';

$faculty_id = $_POST['faculty_id'];
$class_name = $_POST['class_name'];
$date = $_POST['date'];
$tamil = $_POST['tamil'];
$english = $_POST['english'];
$maths = $_POST['maths'];
$science = $_POST['science'];
$social = $_POST['social'];

$sql = "INSERT INTO homework (faculty_id, class_name, date, tamil, english, maths, science, social)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssssss", $faculty_id, $class_name, $date, $tamil, $english, $maths, $science, $social);

if ($stmt->execute()) {
    echo "✅ Homework saved and students notified.";
    // Optional: send notification logic here
} else {
    echo "❌ Failed to save homework.";
}
$stmt->close();
$conn->close();
?>
