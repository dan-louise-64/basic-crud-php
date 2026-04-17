<?php
include "../connection/connection.php";
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
  $sql = 'SELECT * FROM online_tech_table WHERE is_deleted = 0';
  $result = $mysqli->query($sql);
  $data = array();
  while ($row = $result->fetch_assoc()) {
    $data[] = $row;
  }
  echo json_encode($data);
}
