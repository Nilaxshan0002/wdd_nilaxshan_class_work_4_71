<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Switch Statement</h1>
    <hr>
    <?php

        $season = 2;
        
        switch($season){
            case 1:
                echo "Spring";
                break;
            case 2:
                echo "Summer";
                break;
            case 3:
                echo "Autumn";
                break;      
            case 4:
                echo "Winter";
                break;
            default:
                echo "Invalid Season";
        }



    ?>



</body>
</html>