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
  
  //lets make a copy of this record to the vehicle_archive
  //table before we permanently delete the record
  $sqlArch = "insert into vehicle_archive select * from vehicle where vid=$vid";
  $y = $mysqli->query($sqlArch);
  
  if($y>0){
    //build the SQL command dynamically
    $sql = "delete from vehicle where vid=$vid ";

    //execute the sql command
    $x = $mysqli->query($sql);
    if($x>0){
      //success
      header("location:delete_vehicle_4.php?status=pass");
    }else{
      //failed
      header("location:delete_vehicle_4.php?status=fail");
    }

  }//end if
    

  




?>