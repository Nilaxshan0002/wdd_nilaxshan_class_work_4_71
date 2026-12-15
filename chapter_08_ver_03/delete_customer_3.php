<?php
 require("validate_user.php");
 if($_SESSION['user_grp']!="admin"){
  header("location:invalid_login.php");
 }
 //db connection
 require("db_connection.php");

 //code bank
 require("code_bank_inc.php");
 
 //copy the contents sent from previous form in variables
 $cid = $_REQUEST['cid'];
 
 // Get profile picture filename before deletion
 $destination = getCustomerProfile($cid);
 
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

 // Backup this record to customer_archive table before permanent deletion
 $sqlArch = "INSERT INTO customer_archive (cid, name, address, contact, due, profile) 
             SELECT cid, name, address, contact, due, profile FROM customer WHERE cid=$cid";
 $y = $mysqli->query($sqlArch);

 if($y > 0){
    // Build the SQL command dynamically
    $sql = "DELETE FROM customer WHERE cid=$cid";

    // Execute the sql command
    $x = $mysqli->query($sql);
    if($x > 0){
      // Success
      // If this record contains a custom profile picture, delete it
      if($destination != "default.jpg" && file_exists("images/" . $destination)){
        unlink("images/" . $destination);
      }
      header("location:delete_customer_4.php?status=pass&cid=$cid");
    }else{
      // Failed
      header("location:delete_customer_4.php?status=fail&cid=$cid");
    }
 } else {
    // Archive failed
    header("location:delete_customer_4.php?status=fail&cid=$cid");
 }
?>