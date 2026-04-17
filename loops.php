<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PHP loops</title>
</head>

<body>
  <?php
  // for loop
  echo "For Loops<br>";
  for ($i = 0; $i <= 10; $i++) {
    echo "This is loop no." . $i . "<br>";
  }

  //while loop
  echo "<br>While Loops<br>";
  $j = 0;
  while ($j <= 10) {
    echo "This is loop no." . $j . "<br>";

    $j++;
  }

  // do while loop
  echo "<br>Do While Loops<br>";
  $k = 0;
  do {
    echo "This is loop no." . $k . "<br>";

    $k++;
  } while ($k <= 10);
  ?>
</body>

</html>