<?php
  //database connection file
  $server = "localhost";
  $user = "root";
  $password = "";
  $db_name  = "db_hnd71_web";

  //lets build a mysqli object
  $mysqli = "";

  try {
      $mysqli = new mysqli($server, $user, $password, $db_name);
      //echo "Connected successfully";
  } catch (mysqli_sql_exception $e) {      
      die("Connection Failed: " . $e->getMessage());
  }
 


?>