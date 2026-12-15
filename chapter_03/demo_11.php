<?php
// break statement (jump statement)

$i = 1;

while($i <= 25){
    echo "i is : $i <br />";
    $i++;

    if($i >= 12){
        break;
    }
}

echo "I am outside the loop : $i";
?>
