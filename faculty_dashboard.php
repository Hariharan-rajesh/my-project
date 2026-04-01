<?php
session_start();
include 'db_connect.php';

// Redirect if not logged in
if (!isset($_SESSION['faculty_name'])) {
    header("Location: common_login.php");
    exit();
}

$facultyName = $_SESSION['faculty_name'];

$sql = "SELECT faculty_id, name, qualification, contact FROM faculty WHERE name = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $facultyName);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    echo "Faculty not found.";
    exit();
}

$faculty = $result->fetch_assoc();

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Faculty Dashboard</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f4f6f9;
      margin: 0;
      padding: 20px;
    }
    .dashboard {
      max-width: 600px;
      margin: auto;
      background: white;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      text-align: center;
    }
    h2 {
      margin-bottom: 10px;
    }
    .info {
      margin: 10px 0;
      font-size: 18px;
    }
    .class-btn {
      margin-top: 20px;
      padding: 12px 20px;
      font-size: 18px;
      background-color: #007bff;
      color: white;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: background 0.3s;
    }
    .class-btn:hover {
      background-color: #0056b3;
    }
    .error {
      color: red;
      font-weight: bold;
      font-size: 18px;
      margin-top: 40px;
    }
  </style>
</head>
<body>

  <div class="dashboard">
    <?php if (empty($faculty['faculty_id']) || empty($faculty['contact'])): ?>
      <div class="error">
        Faculty details not found or incomplete. Contact admin.
      </div>
    <?php else: ?>
      <h2>Welcome, <?php echo htmlspecialchars($faculty['name']); ?></h2>
      <div class="info">ID: <?php echo htmlspecialchars($faculty['faculty_id']); ?></div>
      <div class="info">Qualification: <?php echo htmlspecialchars($faculty['qualification']); ?></div>
      <div class="info">Contact: <?php echo htmlspecialchars($faculty['contact']); ?></div>
      <form method="post" action="faculty-actions.php">
        <input type="hidden" name="facultyID" value="<?php echo htmlspecialchars($faculty['faculty_id']); ?>">
        <button class="class-btn" type="submit">Manage Faculty</button>
      </form>
    <?php endif; ?>
  </div>

</body>
</html>
