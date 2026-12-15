<?php
//start the session 1st before anything else
session_start();
 
if(isset($_SESSION['user_id'])){

}
else{
    //login failed or user directly accessing
    //immediately direct to invalid login page
    header("location:invalid_login.php");
}
?>