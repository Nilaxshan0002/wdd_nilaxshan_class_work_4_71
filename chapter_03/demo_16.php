<?php
// function
function greetTheClass(){
    echo "<br />Have a nice day!<br />";
}

// a function that takes parameters
function addNumbers($n1, $n2){
    $tot = $n1 + $n2;
    echo "total is : $tot <br />";
}

// function that returns a value
function getAverage($a, $b, $c){
    return ($a + $b + $c) / 3;
}

// a function with optional arguments
function decorateText($text, $color, $size = "12px"){
    echo "<span style='color:$color; font-size:$size;'>";
    echo $text;
    echo "</span>";
}

// calling the function
decorateText("PHP Programming", "red", "25px");
echo "<hr />";

decorateText("Java", "#00ff0b", "40px"); // corrected color code
echo "<br />";

decorateText("Python", "blue"); // uses default size
?>
