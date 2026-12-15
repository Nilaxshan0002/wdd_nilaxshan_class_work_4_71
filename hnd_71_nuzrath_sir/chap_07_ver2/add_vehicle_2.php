<?php
 require("validate_user.php");

 //db connection
 require("db_connection.php");
 
 //debug  code - see whether all data recieved
 /*echo "<pre>";
 print_r($_REQUEST);
 die();*/

  //make php variable and copy content from $_REQUEST array

 $make  = $_REQUEST['make'];
 $model = $_REQUEST['model'];
 $price = $_REQUEST['price'];

 //build a dynamic sql command to add data (insert)
 $sql = "insert into vehicle (make,model,price) values(";
 $sql .= "'$make',";
 $sql .= "'$model',";
 $sql .= "$price)";
 
 //check the SQL command is correctly getting generated
 //echo $sql;

 //execute the sql command
 $x = $mysqli->query($sql);

 if($x>0){
     //echo "Vehicle Record Successfully Created.!";
     header("location:add_vehicle_3.php?status=pass");
 }else{
     //echo "Adding new Vehicle Record - FAILED.!";
     header("location:add_vehicle_3.php?status=fail");
 }


?>