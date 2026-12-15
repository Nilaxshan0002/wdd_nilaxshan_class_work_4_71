<?php

    echo "<pre>";
    print_r($_REQUEST);

    print_r($_FILES);

    echo "lets move the uploaded file to proper folder <br />";

    /*$filename = $_FILES['picture']['tmp_name'];
    $destination = $_FILES['picture']['name'];*/

    $filename = $_FILES['picture']['tmp_name'];//no change
    $destination = rand() . rand() . rand() . ".jpg";//created dynamically


    if($_FILES['picture']['error']==0 && $_FILES['picture']['type']=="image/jpeg"){

        $x = move_uploaded_file($filename,"large/" . $destination);
        if($x > 0){
            echo "File Upload Success.!";
        }else{
            echo "File Uploading Failed.!";
        }
    }else{
        echo "Invalid File format or Error Occurred.!";
    }

    echo "</pre>";


?>