<?php
// Create uploads directory if it doesn't exist
if (!is_dir("images")) {
    mkdir("images", 0755, true);
}

echo "<h3>Customer Management - File Upload Test Results</h3>";
echo "<hr>";
echo "<pre>";

echo "Form Data Received:\n";
print_r($_REQUEST);

echo "\n\nFile Data Received:\n";
print_r($_FILES);

echo "\n\nFile Upload Process:\n";

// Check if file was actually uploaded
if(isset($_FILES['profile']) && $_FILES['profile']['error'] == 0) {
    
    $filename = $_FILES['profile']['tmp_name'];
    $original_name = $_FILES['profile']['name'];
    $file_type = $_FILES['profile']['type'];
    $file_size = $_FILES['profile']['size'];
    
    // Generate a unique filename
    $file_extension = pathinfo($original_name, PATHINFO_EXTENSION);
    $destination = "customer_" . time() . "_" . rand(1000, 9999) . "." . $file_extension;
    
    echo "Original filename: " . $original_name . "\n";
    echo "Temporary location: " . $filename . "\n";
    echo "File type: " . $file_type . "\n";
    echo "File size: " . $file_size . " bytes\n";
    echo "Generated filename: " . $destination . "\n\n";
    
    // Validate file type
    $allowed_types = ['image/jpeg', 'image/jpg'];
    
    if(in_array($file_type, $allowed_types)) {
        
        // Move uploaded file to images directory
        $target_path = "images/" . $destination;
        $x = move_uploaded_file($filename, $target_path);
        
        if($x > 0) {
            echo "✅ File Upload Successful!\n";
            echo "✅ File saved as: " . $destination . "\n";
            echo "✅ Location: images/" . $destination . "\n";
            
            // Display customer data
            echo "\n📋 Customer Information:\n";
            echo "Name: " . ($_REQUEST['name'] ?? 'Not provided') . "\n";
            echo "Contact: " . ($_REQUEST['contact'] ?? 'Not provided') . "\n";
            
        } else {
            echo "❌ File Upload Failed!\n";
            echo "❌ Could not move file to destination.\n";
        }
        
    } else {
        echo "❌ Invalid File Format!\n";
        echo "❌ Only JPEG/JPG images are allowed.\n";
        echo "❌ Your file type: " . $file_type . "\n";
    }
    
} else {
    echo "❌ No file uploaded or upload error occurred.\n";
    
    if(isset($_FILES['profile'])) {
        echo "❌ Upload error code: " . $_FILES['profile']['error'] . "\n";
        
        // Common upload error codes
        $upload_errors = array(
            0 => 'No errors',
            1 => 'File exceeds upload_max_filesize',
            2 => 'File exceeds MAX_FILE_SIZE',
            3 => 'File only partially uploaded',
            4 => 'No file was uploaded',
            6 => 'Missing a temporary folder',
            7 => 'Failed to write file to disk',
            8 => 'A PHP extension stopped the file upload'
        );
        
        if(isset($upload_errors[$_FILES['profile']['error']])) {
            echo "❌ Error meaning: " . $upload_errors[$_FILES['profile']['error']] . "\n";
        }
    }
}

echo "\n\n";
echo "<a href='upload_test_1.php' class='btn btn-primary'>Back to Upload Test</a>";
echo " | ";
echo "<a href='dashboard.php' class='btn btn-secondary'>Go to Dashboard</a>";

echo "</pre>";
?>