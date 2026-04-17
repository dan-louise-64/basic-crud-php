<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="refresh" content="0;url=../dbconnection.php" />

  <title>Document</title>
</head>

<body>

</body>

</html>

<?php
include '../connection/connection.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  // Collect and sanitize/default the inputs
  $first_name = $_POST['add_first_name'] ?? '';
  $last_name = $_POST['add_last_name'] ?? '';
  $age = $_POST['add_age'] ?? 0;
  $gender = $_POST['add_gender'] ?? '';

  // Prepare the INSERT statement
  $stmt = $mysqli->prepare("INSERT INTO `online_tech_table` (`first_name`, `last_name`, `age`, `gender`) VALUES (?, ?, ?, ?)");

  // Bind parameters 
  // "ssis" means: string, string, integer, string
  $stmt->bind_param("ssis", $first_name, $last_name, $age, $gender);

  if ($stmt->execute()) {
    echo json_encode(['success' => '1']);
  } else {
    echo json_encode(['success' => '0']);
  }

  $stmt->close();
}
