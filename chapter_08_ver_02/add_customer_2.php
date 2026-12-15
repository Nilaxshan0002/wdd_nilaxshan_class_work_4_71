<?php
require("validate_user.php");

// db connection
require("db_connection.php");

// ---------------------------
// Check if table exists, create if not
// ---------------------------
$table_check = $mysqli->query("SHOW TABLES LIKE 'customer'");
if($table_check->num_rows == 0){
    $create_table_sql = "
    CREATE TABLE customer (
        cid INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        address VARCHAR(255),
        contact VARCHAR(20),
        due DECIMAL(10,2) DEFAULT '0.00',
        profile VARCHAR(255) DEFAULT 'default.jpg'
    )";
    $mysqli->query($create_table_sql);
}

// ---------------------------
// Get form data with validation
// ---------------------------
$name    = trim($_POST['name'] ?? '');
$address = trim($_POST['address'] ?? '');
$contact = trim($_POST['contact'] ?? '');
$due     = $_POST['due'] ?? 0;

// Validate required fields
if(empty($name) || empty($address) || empty($contact)) {
    header("Location: add_customer_1.php?error=Please fill all required fields");
    exit();
}

// Validate due amount is numeric
if(!is_numeric($due)) {
    $due = 0;
}

// ---------------------------
// Handle profile upload
// ---------------------------
$profile_name = "default.jpg"; // Default value

if(isset($_FILES['profile']) && $_FILES['profile']['error'] == 0 && $_FILES['profile']['size'] > 0){
    // Only process if a file was actually uploaded
    if(!is_dir("images")){
        mkdir("images", 0755, true); // create images folder if not exists
    }
    
    // Validate file type (JPEG only)
    $allowed_types = ['image/jpeg', 'image/jpg'];
    $file_type = $_FILES['profile']['type'];
    
    if(in_array($file_type, $allowed_types)) {
        $profile_name = time() . "_" . basename($_FILES['profile']['name']);
        $source_path = $_FILES['profile']['tmp_name'];
        $target_path = "images/" . $profile_name;
        
        if(!move_uploaded_file($source_path, $target_path)) {
            $profile_name = "default.jpg"; // Fallback if upload fails
        }
    } else {
        $profile_name = "default.jpg"; // Fallback if invalid file type
    }
}

// ---------------------------
// Insert data into customers table
// ---------------------------
$stmt = $mysqli->prepare("INSERT INTO customer (name, address, contact, due, profile) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssds", $name, $address, $contact, $due, $profile_name);

if($stmt->execute()){
    header("Location: add_customer_3.php?status=pass");
} else {
    // Log the error for debugging
    error_log("Database error: " . $stmt->error);
    header("Location: add_customer_3.php?status=fail");
}

$stmt->close();
$mysqli->close();
?>