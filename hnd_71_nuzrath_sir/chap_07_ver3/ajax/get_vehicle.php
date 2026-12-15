<?php
 //db connection
 require("../db_connection.php");

 /*echo "<pre>";
 echo print_r($_REQUEST);
 echo "</pre>";*/
 $vid = $_REQUEST['vid'];

 $sql = "select * from vehicle where vid=$vid";
 $rs = $mysqli->query($sql);

 if(mysqli_num_rows($rs)>0){
    $row = mysqli_fetch_assoc($rs);
    echo "<pre>";
    //print_r($row);
    echo "<p>ID : $row[vid]</p>";
    echo "<p>Make : $row[make]</p>";
    echo "<p>Model : $row[model]</p>";
    echo "<p>Price : $row[price]</p>";
    echo "<img src='../vehicle_pics/thumb/$row[picture]' style='max-width:200px;'>";
    echo "</pre>";
 }else{
     echo "<h3>ERROR - NO RECORDS FOUND.!</h3>";
 }

?>