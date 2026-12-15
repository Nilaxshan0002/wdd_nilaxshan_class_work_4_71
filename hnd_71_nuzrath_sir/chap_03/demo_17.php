<?php
  //quiz

    function printMyName($name){

      for($i = 1; $i<= 6; $i++)
        echo "<h$i>$name</h$i>";        

    }

    function drawTable($rows){
      ?>
        <table border=1 width=500>
        <?php
          for($i=0; $i<$rows; $i++){
            echo "<tr>";
            echo "<td>Data</td> <td> Data</td>";
            echo "</tr>";
          }
        ?>
        </table>
      <?php
    }



    //caling the function
    printMyName("John");
    echo "<hr >";
    drawTable(6);

?>