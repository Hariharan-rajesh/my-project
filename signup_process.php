<?php
require 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT); // Hash password
    $role = $_POST['role'];

    // Check if the username or email already exists
    $sql = "SELECT * FROM users WHERE username = ? OR email = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("Query failed: " . $conn->error);
    }
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        die("User already exists! <a href='common_login.html'>Login here</a>");
    } else {
        // Insert new user
        $insert_sql = "INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)";
        $insert_stmt = $conn->prepare($insert_sql);
        if (!$insert_stmt) {
            die("Insert query failed: " . $conn->error);
        }
        $insert_stmt->bind_param("ssss", $username, $email, $password, $role);

        if ($insert_stmt->execute()) {
            echo "Signup successful! <a href='common_login.html'>Login now</a>";
        } else {
            die("Error inserting data: " . $conn->error);
        }
    }

    $stmt->close();
    $insert_stmt->close();
    $conn->close();
}
?>
