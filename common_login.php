<?php
session_start();
require 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role = $_POST['role'];

    // Check if user exists in users table
    $sql = "SELECT * FROM users WHERE username = ? AND role = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $username, $role);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Verify password
        if (password_verify($password, $user['password'])) {
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            // Redirect to the respective dashboard
            if ($user['role'] == "admin") {
                header("Location: admin_dashboard.html");
            } elseif ($user['role'] == "faculty") {
                // ✅ Get faculty details from faculty table using faculty_id
                $facultyQuery = $conn->prepare("SELECT faculty_id, name FROM faculty WHERE name = ?");
                $facultyQuery->bind_param("s", $username);
                $facultyQuery->execute();
                $facultyResult = $facultyQuery->get_result();

                if ($facultyResult->num_rows === 1) {
                    $faculty = $facultyResult->fetch_assoc();
                    $_SESSION['faculty_id'] = $faculty['faculty_id']; // Save faculty_id to session
                    $_SESSION['faculty_name'] = $faculty['name']; // Save faculty name to session
                    header("Location: faculty_dashboard.php"); // Redirect to faculty dashboard
                } else {
                    echo "Faculty details not found. Contact admin.";
                }
            } else {
                header("Location: student_dashboard.html");
            }
            exit();
        } else {
            echo "Invalid password! <a href='common_login.html'>Try again</a>.";
        }
    } else {
        echo "User not found! Please <a href='signup.html'>Sign up first</a>.";
    }

    $stmt->close();
    $conn->close();
}
?>
