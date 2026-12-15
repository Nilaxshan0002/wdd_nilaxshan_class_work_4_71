<?php
 require("validate_user.php");

 //db connection
 require("db_connection.php");
 
 //common functions
 require("code_bank_inc.php");

  //make php variable and copy content from $_REQUEST array

 $name    = htmlentities(addslashes($_REQUEST['name']));
 $address = htmlentities(addslashes($_REQUEST['address']));
 $contact = htmlentities(addslashes($_REQUEST['contact']));
 $due     = htmlentities(addslashes($_REQUEST['due']));

 //build a dynamic sql command to add data (insert)
 $sql = "insert into customer (name, address, contact, due, profile) values(";
 $sql .= "'$name',";
 $sql .= "'$address',";
 $sql .= "'$contact',";
 $sql .= "$due,";
 $sql .= "'default.jpg')";
 
 //check the SQL command is correctly getting generated
 //echo $sql;

 //execute the sql command
 $x = $mysqli->query($sql);

 if($x>0){
     //echo "Customer Record Successfully Created.!";
     //check whether a file has been uploaded
     if($_FILES['profile']['error'] == 0 && ($_FILES['profile']['type']=="image/jpeg" || $_FILES['profile']['type']=="image/jpg")){
         //following line gets the last inserted DB table record primary key 
         //auto incremented value
        $last_id = $mysqli->insert_id;
        $filename  = $_FILES['profile']['tmp_name'];
        $destination = $last_id . "_" . rand().rand().rand(). ".jpg";

        $y = move_uploaded_file($filename,"images/".$destination);
        if($y > 0){
            //lets update the database table field profile            
            $sql2 = "update customer set ";
            $sql2 .= "profile='$destination' where cid=$last_id";
            $z = $mysqli->query($sql2);
        }
     }

     header("location:add_customer_3.php?status=pass");
 }else{
     //echo "Adding new Customer Record - FAILED.!";
     header("location:add_customer_3.php?status=fail");
 }
?>