<?php
include 'db_connect.php';

$sql = "SELECT * FROM faculty";
$result = $conn->query($sql);
$facultyList = [];

while ($row = $result->fetch_assoc()) {
    $facultyList[] = $row;
}

echo json_encode($facultyList);
?>
