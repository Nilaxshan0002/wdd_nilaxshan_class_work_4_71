<?php
 require("validate_user.php");

 //db connection
 require("db_connection.php");
 //debug code
//  echo "<pre>";
//  print_r($_REQUEST);
//  echo "</pre>";

 //copy the contents sent from previous form in variables
    $vid   = $_REQUEST['vid'];
    $make  = $_REQUEST['make'];
    $model = $_REQUEST['model'];
    $price = $_REQUEST['price'];

  //build the SQL command dynamically
  $sql = "update vehicle set ";
  $sql.= "make='$make',";
  $sql.= "model='$model',";
  $sql.= "price=$price where vid=$vid ";

  //execute the sql command
  $x = $mysqli->query($sql);
  if($x>0){
    //success
    header("location:edit_vehicle_4.php?status=pass");
  }else{
    //failed
    header("location:edit_vehicle_4.php?status=fail");
  }




?>