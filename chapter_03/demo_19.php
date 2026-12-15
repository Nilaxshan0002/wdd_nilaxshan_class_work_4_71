<?php

// function to draw a table with numbers of rows and columns
function drawTable($rows, $columns){
    ?>
    <table border="1" width="500">
        <?php
        for($i = 1; $i <= $rows; $i++){
            echo "<tr>";
            for($j = 1; $j <= $columns; $j++){
                echo "<td>Data $i, Data $j</td>";
            }
            echo "</tr>";
        }
        ?>
    </table>
    <?php
}
drawTable(4, 3); 
?>
