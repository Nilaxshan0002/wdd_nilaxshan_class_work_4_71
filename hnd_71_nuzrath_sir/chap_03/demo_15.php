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


  //calling the function
  $x = getAverage(50,50,50);
  echo "<hr />";
  echo getAverage(25,40,30);
  
  


?>