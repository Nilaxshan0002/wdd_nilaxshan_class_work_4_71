<?php
// function without parameters
function greetTheClass(){
    echo "<br />Have a nice day!<br />";
}

// a function that takes parameters
function addNumbers($n1, $n2){
    $tot = $n1 + $n2;
    echo "Total is : $tot <br />";
}

// function that returns a value
function getAverage($a, $b, $c){
    return ($a + $b + $c) / 3;
}

// calling the functions
greetTheClass();

addNumbers(10, 20);
addNumbers(100, 50);

echo "<hr />";

$x = getAverage(50, 50, 50);
echo "Average 1 is : $x <br />";

echo "Average 2 is : " . getAverage(25, 30, 40);
?>
