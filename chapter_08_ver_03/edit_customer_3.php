<?php
 require("validate_user.php");

 //db connection
 require("db_connection.php");

 //code bank
 require("code_bank_inc.php");

 //copy the contents sent from previous form in variables
    $cid     = $_REQUEST['cid'];
    $name    = $_REQUEST['name'];
    $address = $_REQUEST['address'];
    $contact = $_REQUEST['contact'];
    $due     = $_REQUEST['due'];

  //build the SQL command dynamically - FIXED: using 'cid' instead of 'id'
  $sql = "update customer set ";
  $sql.= "name='$name',";
  $sql.= "address='$address',";
  $sql.= "contact='$contact',";
  $sql.= "due='$due' where cid=$cid";

  //execute the sql command
  $x = $mysqli->query($sql);
  
  if($x>0){//success
    //make sure a file has been uploaded
    if($_FILES['profile']['error'] == 0 && ($_FILES['profile']['type']=="image/jpeg" || $_FILES['profile']['type']=="image/jpg")){
      $destination = getCustomerProfile($cid);
      if($destination=='default.jpg'){
        //we need to generate a new file name
        $destination = $cid . "_" .rand().rand().rand().".jpg";
      }
      $y = move_uploaded_file($_FILES['profile']['tmp_name'],"images/".$destination);
      
      // Update the profile picture in database
      $sql2 = "update customer set profile='$destination' where cid=$cid";
      $z = $mysqli->query($sql2);
    }
    header("location:edit_customer_4.php?status=pass");
  }else{
    //failed
    header("location:edit_customer_4.php?status=fail");
  }
?>