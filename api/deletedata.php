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
  $user_id = $_POST['delete_user_id'] ?? null;

  // Check if ID exists before trying to update
  if (!$user_id) {
    echo json_encode(['success' => '0', 'message' => 'No ID provided']);
    exit;
  }

  // Prepare the UPDATE statement
  $sql = "UPDATE `online_tech_table` SET `is_deleted` = 1 WHERE `user_id` = ?";

  $stmt = $mysqli->prepare($sql);

  // Bind parameters 
  // "i" -> integer (for the ID)
  $stmt->bind_param("i", $user_id);

  // Execute and respond
  if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
      // affected_rows checks if the record actually existed and was changed
      echo json_encode(['success' => '1', 'message' => 'Record updated successfully']);
    } else {
      echo json_encode(['success' => '1', 'message' => 'No changes made or ID not found']);
    }
  } else {
    echo json_encode(['success' => '0', 'error' => $stmt->error]);
  }

  $stmt->close();
}
