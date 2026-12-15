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


  //calling the function
  addNumbers(50,25);
  addNumbers(800,50);


?>