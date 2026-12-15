<?php
    //associative array
    //array elements will be refered by names (text)
    $student = array(  "stdNo" => "001",
                       "name"  => "Anne",
                       "address" => "Kandy",
                       "contact" => "077 4567891",
                       "batchNo" => "HND 71",
                       "dueAmt" => 25000);    
    //accessing an item
    echo $student["name"];
    echo "<br /><pre>";  

    var_dump($student);
    print_r($student);

?>