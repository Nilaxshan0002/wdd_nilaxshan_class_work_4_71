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

// Optional: Additional function to display customer profile picture
function displayCustomerProfile($cid, $width = '50px', $height = '50px') {
    $profile = getCustomerProfile($cid);
    $image_path = 'images/' . $profile;
    
    // Check if file exists
    if(file_exists($image_path)) {
        return '<img src="' . $image_path . '" style="width:' . $width . '; height:' . $height . '; object-fit:cover; border-radius:50%;">';
    } else {
        // Fallback to default image
        return '<img src="images/default.jpg" style="width:' . $width . '; height:' . $height . '; object-fit:cover; border-radius:50%;">';
    }
}
?>