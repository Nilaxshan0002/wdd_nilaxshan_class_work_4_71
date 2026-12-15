<?php
 require("validate_user.php");

 //db connection
 require("db_connection.php");
 
 //common functions
 require("code_bank_inc.php");

 //debug  code - see whether all data recieved
 /*echo "<pre>";
 print_r($_REQUEST);
 die();*/

  //make php variable and copy content from $_REQUEST array

 $make  = htmlentities(addslashes($_REQUEST['make']));
 $model = htmlentities(addslashes($_REQUEST['model']));
 $price = htmlentities(addslashes($_REQUEST['price']));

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
    //check whether a file has been uploaded
     if($_FILES['picture']['error'] == 0 && $_FILES['picture']['type']=="image/jpeg" ){
         //following line gets the last inserted DB table record primary key 
         //auto incremented value
        $last_id = $mysqli->insert_id;
        $filename  = $_FILES['picture']['tmp_name'];
        $destination = $last_id . "_" . rand().rand().rand(). ".jpg";

        $y = move_uploaded_file($filename,"vehicle_pics/large/".$destination);
        if($y > 0){
            //copy the pic to thumb folder then resize the pic and 
            $z = copy("vehicle_pics/large/$destination","vehicle_pics/thumb/$destination");
            if($z>0){//copying as success! lets reize
                resizeThumbPicture("vehicle_pics/thumb/",$destination);
            }
            //lets update the database table field picture            
            $sql2 = "update vehicle set ";
            $sql2 .= "picture='$destination' where vid=$last_id";
            $z = $mysqli->query($sql2);
            
        }

     }

     header("location:add_vehicle_3.php?status=pass");
 }else{
     //echo "Adding new Vehicle Record - FAILED.!";
     header("location:add_vehicle_3.php?status=fail");
 }


?>