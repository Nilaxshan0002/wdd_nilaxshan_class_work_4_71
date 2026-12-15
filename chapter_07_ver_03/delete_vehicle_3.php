<?php
 require("validate_user.php");
 if($_SESSION['user_grp']!="admin"){
  header("location:invalid_login.php");
 }
 //db connection
 require("db_connection.php");

 //code bank
 require("code_bank_inc.php");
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

  $destination = getVehiclePicture($vid);

  if($y>0){
    //build the SQL command dynamically
    $sql = "delete from vehicle where vid=$vid ";

    //execute the sql command
    $x = $mysqli->query($sql);
    if($x>0){
      //success
      //if this record contains a picture lets delete it
      
      if($destination != "default.jpg"){
        unlink("vehicle_pics/large/$destination");
        unlink("vehicle_pics/thumb/$destination");
      }
      header("location:delete_vehicle_4.php?status=pass");
    }else{
      //failed
      header("location:delete_vehicle_4.php?status=fail");
    }

  }//end if
    

  




?>