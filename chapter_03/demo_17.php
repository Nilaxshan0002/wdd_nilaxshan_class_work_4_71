<?php
//function

function printMyName($name){
    for($i = 1; $i <= 6; $i++){
        echo "<h$i>$name</h$i>";
    }
}

//call function
printMyName("Nilaxshan");
?>
