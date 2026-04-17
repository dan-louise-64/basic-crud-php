<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PHP Basics</title>
</head>

<body>
  <?php
  // function myFunction($num1, $num2)
  // {
  //   echo "My numbers are: " . $num1 . " and " . $num2;
  // }
  // $message = "Hello World!";
  // echo "My message is: " . $message . " End of message<br>";
  // myFunction(12, 34);



  //global variables - variable declared outside a function

  $globalVar = "I am a global variable!";

  function echoGlobalVar()
  {
    //this does not work
    echo $globalVar . " - this is printed inside a function<br>";

    global $globalVar;
    echo $globalVar . " - this is printed inside a function<br>";

    echo $GLOBALS['globalVar'] . " - this is printed inside a function<br>";
  }

  echoGlobalVar();

  echo $globalVar . " - this is printed outside a function<br>";

  //local variable - variable declared in a function

  function echoLocalVar()
  {
    $localVar = "I am a local variable";
    echo $localVar . " - this is printed inside a function<br>";
  }

  echoLocalVar();

  echo $localVar . " - this is printed outside a function<br>";

  function echoStaticVar()
  {
    static $staticNum = 1;
    echo $staticNum . " - this is printed inside a function<br>";
    $staticNum++;
  }

  echoStaticVar();
  echoStaticVar();
  echoStaticVar();
  echoStaticVar();
  echoStaticVar();
  echoStaticVar();

  // conditionals

  $myNumber = 25;
  if ($myNumber >= 25) {
    echo "my number is greater than or equal to 25<br>";
  } else {
    echo "my number is lesser than 25<br>";
  }

  //shorthand
  $result = $myNumber >= 25 ? "greater than or equal<br>" : "lesser<br>";
  echo $result;

  //switch case
  $myString = "cherries";

  switch ($myString) {
    case "apple":
      echo "You like apples";
      break;
    case "banana":
      echo "You like bananas";
      break;
    default:
      echo "You like something else";
  }
  ?>





</body>

</html>