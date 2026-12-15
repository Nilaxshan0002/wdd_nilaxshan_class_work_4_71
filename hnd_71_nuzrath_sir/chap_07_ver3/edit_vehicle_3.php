<?php
 require("validate_user.php");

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
  if($x>0){//success
    //make sure a file has been uploaded
    if($_FILES['picture']['error'] == 0 && $_FILES['picture']['type']=="image/jpeg"){
      $destination = getVehiclePicture($vid);
      if($destination=='default.jpg'){
        //we need to generate a new file name
        $destination = $vid . "_" .rand().rand().rand().".jpg";
      }
      $y = move_uploaded_file($_FILES['picture']['tmp_name'],"vehicle_pics/large/".$destination);
      copy("vehicle_pics/large/$destination","vehicle_pics/thumb/$destination");
      resizeThumbPicture("vehicle_pics/thumb/",$destination);
      $sql2 = "update vehicle set picture='$destination' where vid=$vid";
      $z = $mysqli->query($sql2);
    }
    header("location:edit_vehicle_4.php?status=pass");
  }else{
    //failed
    header("location:edit_vehicle_4.php?status=fail");
  }




?>