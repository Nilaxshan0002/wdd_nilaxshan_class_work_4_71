<?php
 require("validate_user.php");
 
 //db connection
 require("db_connection.php");

 //copy the contents sent from previous form in variables
 $cid = $_REQUEST['cid'];

 // First, check if customer_archive table exists, if not create it
 $check_table_sql = "SHOW TABLES LIKE 'customer_archive'";
 $table_result = $mysqli->query($check_table_sql);

 if($table_result->num_rows == 0) {
     // Create the archive table if it doesn't exist
     $create_table_sql = "CREATE TABLE customer_archive (
         cid INT(11) NOT NULL,
         name VARCHAR(100) NOT NULL,
         address VARCHAR(255) NOT NULL,
         contact VARCHAR(15) NOT NULL,
         due DECIMAL(10,2) NOT NULL DEFAULT '0.00',
         profile VARCHAR(255) NOT NULL DEFAULT 'Default.jpg',
         deleted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
         PRIMARY KEY (cid, deleted_at)
     )";
     $mysqli->query($create_table_sql);
 }

 //backup this record to customer_archive table before permanent deletion
 //FIXED: using 'cid' instead of 'id' and fixed column names
 $sqlArch = "INSERT INTO customer_archive (cid, name, address, contact, due, profile) 
             SELECT cid, name, address, contact, due, profile FROM customer WHERE cid=$cid";
 $y = $mysqli->query($sqlArch);

 if($y > 0){
    //build the SQL command dynamically
    //FIXED: using 'cid' instead of 'id'
    $sql = "delete from customer where cid=$cid";

    //execute the SQL command
    $x = $mysqli->query($sql);
    if($x > 0){
      //success
      header("location:delete_customer_4.php?status=pass");
    } else {
      //failed
      header("location:delete_customer_4.php?status=fail");
    }
 } else {
    //archive failed
    header("location:delete_customer_4.php?status=fail");
 }
?>