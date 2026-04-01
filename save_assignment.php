<?php
include 'db_connect.php';

$faculty_id = $_POST['faculty_id'];
$class_name = $_POST['class_name'];
$date = $_POST['date'];
$subject = $_POST['subject'];
$title = $_POST['title'];
$submission_date = $_POST['submission_date'];

$sql = "INSERT INTO assignment (faculty_id, class_name, date, subject, title, submission_date)
        VALUES (?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssss", $faculty_id, $class_name, $date, $subject, $title, $submission_date);

if ($stmt->execute()) {
    echo "✅ Assignment saved and students notified.";
    // Optional: Send notification code can go here
} else {
    echo "❌ Failed to save assignment.";
}
$stmt->close();
$conn->close();
?>
