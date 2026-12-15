<?php
  //arrays in PHP
  //method 01 using array function

  $arr = array(25,15,20.5,70,"hello");
  
  //accessing an array element
  echo $arr[2]; //20.5
  echo "<br />";
  echo $arr[4];

  echo "<hr />";
  //lets find the size of the array
  $size = count($arr);
  echo $size;

  echo "<hr />";
  //lets display all the elements using a loop
  for($i=0; $i<$size; $i++){
      echo $arr[$i];
      echo "<br />";
  }

 echo "<br/>";
 foreach($arr as $item){
     echo $item;
     echo "<br/>";
 }



?>