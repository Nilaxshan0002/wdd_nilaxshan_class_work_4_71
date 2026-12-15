<?php
   //functions

  function greetTheClass(){
      echo "<br />Have a nice Day!<br />";
  }

  //a function the takes parameters
  function addNumbers($n1, $n2){
      $tot = $n1 + $n2;
      echo "total is : $tot <br />";
  }

  //a function that returns a value
  function getAverage($a, $b, $c){
    return ($a + $b + $c) /3;
  }

  //a function with optional arguments
  function decorateText($text, $color, $size="12px"){
    echo "<span style='color:$color;font-size:$size'>";
    echo $text;
    echo "</span>";
  }


  //calling the function
 
  decorateText("PHP Programming","red","25px");
  echo "<br />";
  decorateText("Java","#00ff00","40px");
  echo "<br />";
  decorateText("Python","blue");
  


?>