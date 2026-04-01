<?php
include 'db_connect.php';

if (isset($_GET['facultyId'])) {
    $facultyId = $_GET['facultyId'];

    $sql = "DELETE FROM faculty WHERE faculty_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $facultyId);

    if ($stmt->execute()) {
        echo "Faculty removed successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>
