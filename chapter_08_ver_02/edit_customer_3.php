<?php
 require("validate_user.php");
 
 //db connection
 require("db_connection.php");

 //copy the contents sent from previous form in variables
    $cid     = $_REQUEST['cid'];
    $name    = $_REQUEST['name'];
    $address = $_REQUEST['address'];
    $contact = $_REQUEST['contact'];
    $due     = $_REQUEST['due'];
    $profile = $_REQUEST['profile'];

  //build the SQL command dynamically - FIXED: using 'cid' instead of 'id'
  $sql = "update customer set ";
  $sql.= "name='$name',";
  $sql.= "address='$address',";
  $sql.= "contact='$contact',";
  $sql.= "due='$due',";
  $sql.= "profile='$profile' where cid=$cid";

  //execute the sql command
  $x = $mysqli->query($sql);

  if($x>0){
    //success
    header("location:edit_customer_4.php?status=pass");
  }else{
    //failed
    header("location:edit_customer_4.php?status=fail");
  }
?>