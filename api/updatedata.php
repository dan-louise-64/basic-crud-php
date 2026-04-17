<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="refresh" content="0;url=../dbconnection.php" />

  <title>Document</title>
</head>

<body>

</body>

<?php
include '../connection/connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  // Collect and sanitize/default the inputs
  $user_id = $_POST['update_user_id'] ?? null;
  $first_name = $_POST['update_first_name'] ?? '';
  $last_name = $_POST['update_last_name'] ?? '';
  $age = $_POST['update_age'] ?? 0;
  $gender = $_POST['update_gender'] ?? '';

  // Check if ID exists before trying to update
  if (!$user_id) {
    echo json_encode(['success' => '0', 'message' => 'No ID provided']);
    exit;
  }

  // Prepare the UPDATE statement
  $sql = "UPDATE `online_tech_table` SET `first_name` = ?, `last_name` = ?, `age` = ?, `gender` = ? WHERE `user_id` = ?";

  $stmt = $mysqli->prepare($sql);

  // Bind parameters 
  // "ssisi" -> string, string, integer, string, integer (for the ID)
  $stmt->bind_param("ssisi", $first_name, $last_name, $age, $gender, $user_id);

  // Execute and respond
  if ($stmt->execute()) {
    // affected_rows checks if the record actually existed and was changed
    if ($stmt->affected_rows > 0) {
      echo json_encode(['success' => '1', 'message' => 'Record updated successfully']);
    } else {
      echo json_encode(['success' => '1', 'message' => 'No changes made or ID not found']);
    }
  } else {
    echo json_encode(['success' => '0', 'error' => $stmt->error]);
  }

  $stmt->close();
}
