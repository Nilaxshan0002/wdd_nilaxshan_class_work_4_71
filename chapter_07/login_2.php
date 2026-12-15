<?php
 //database connection
 require_once("db_connection.php");

 //begug code
 /*echo "<pre>";
 print_r($_REQUEST);
 echo "</pre>";
 die();*/

  $user_id     = $_REQUEST['user_id'];
  $access_code = $_REQUEST['access_code'];

  //lets check whether the user is existing?
  $sql = "select * from logs where user_id='$user_id'";

  $rs = $mysqli->query($sql);

  if(mysqli_num_rows($rs)>0){
      //user id found
      $row = mysqli_fetch_assoc($rs);
      
      if(($row['user_id']==$user_id) && ($row['access_code']==$access_code)){
            //echo "user name and password are matching..";           
            header("location:dashboard.php");
      }else{
            //echo "invalid login";
            header("location:invalid_login.php");
      }
  }else{
      //user not found
      //echo "invalid login";
      header("location:invalid_login.php");
  }




?>