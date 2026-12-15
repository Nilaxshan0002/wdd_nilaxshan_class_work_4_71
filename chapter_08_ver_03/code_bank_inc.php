<?php
/* image resize function starts here */
function resizeThumbPicture($path, $image_name) {
    $uploadedfile = $path . $image_name; //actual path of the image

    // Capture the original size of the uploaded image
    list($width, $height, $type) = getimagesize($uploadedfile);

    if($width == $height) {
        $newwidth = 150;
        $newheight = 150;
    }
    else if($width > $height) {
        //landscape
        $newwidth = 150;
        $newheight = 120;
    }
    else if($height > $width) {
        //portrait
        $newwidth = 120;
        $newheight = 150;
    }

    if($type == 1) {
        $src = imagecreatefromgif($uploadedfile);
    }
    else if($type == 2) {
        $src = imagecreatefromjpeg($uploadedfile);
    }
    else if($type == 3) {
        $src = imagecreatefrompng($uploadedfile);
    }

    $tmp = imagecreatetruecolor($newwidth, $newheight);
    imagecopyresampled($tmp, $src, 0, 0, 0, 0, $newwidth, $newheight, $width, $height);
    $filename = $path . $image_name;
    imagejpeg($tmp, $filename, 100); //100 means full 100% quality
    imagedestroy($src);
    imagedestroy($tmp); // NOTE: PHP will clean up the temp
}/* image resize function ends here */

//************ file resize code with PHP end

//get the profile picture name from customer table via cid
function getCustomerProfile($cid) {
    global $mysqli;
    $sql = "SELECT profile FROM customer WHERE cid=$cid";
    $rs = $mysqli->query($sql);
    if($rs && mysqli_num_rows($rs) > 0) {
        $row = mysqli_fetch_assoc($rs);
        return $row['profile'];
    }
    return 'default.jpg'; // Return default if not found
}

// Function to display customer profile picture in HTML
function displayCustomerProfile($cid, $width = '50px', $height = '50px', $class = '') {
    $profile = getCustomerProfile($cid);
    $image_path = 'images/' . $profile;
    
    // Check if file exists
    if(file_exists($image_path)) {
        $html = '<img src="' . $image_path . '" ';
        $html .= 'style="width:' . $width . '; height:' . $height . '; object-fit:cover; border-radius:50%;" ';
        $html .= 'class="' . $class . '" ';
        $html .= 'alt="Customer Profile Picture">';
        return $html;
    } else {
        // Fallback to default image
        $html = '<img src="images/default.jpg" ';
        $html .= 'style="width:' . $width . '; height:' . $height . '; object-fit:cover; border-radius:50%;" ';
        $html .= 'class="' . $class . '" ';
        $html .= 'alt="Default Profile Picture">';
        return $html;
    }
}

// Function to format currency (for due amounts)
function formatCurrency($amount) {
    return 'Rs. ' . number_format($amount, 2);
}

// Function to validate customer contact number
function validateContactNumber($contact) {
    // Remove any non-digit characters
    $clean_contact = preg_replace('/[^0-9]/', '', $contact);
    
    // Check if it's a valid Sri Lankan mobile number (starts with 07 and has 10 digits)
    if(preg_match('/^07[0-9]{8}$/', $clean_contact)) {
        return $clean_contact;
    }
    
    return false;
}

// Function to get customer name by ID
function getCustomerName($cid) {
    global $mysqli;
    $sql = "SELECT name FROM customer WHERE cid=$cid";
    $rs = $mysqli->query($sql);
    if($rs && mysqli_num_rows($rs) > 0) {
        $row = mysqli_fetch_assoc($rs);
        return htmlspecialchars($row['name']);
    }
    return 'Unknown Customer';
}

// Function to get total due amount for a customer
function getCustomerDueAmount($cid) {
    global $mysqli;
    $sql = "SELECT due FROM customer WHERE cid=$cid";
    $rs = $mysqli->query($sql);
    if($rs && mysqli_num_rows($rs) > 0) {
        $row = mysqli_fetch_assoc($rs);
        return floatval($row['due']);
    }
    return 0.00;
}
?>