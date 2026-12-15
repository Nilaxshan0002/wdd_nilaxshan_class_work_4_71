<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Working with PHP Control Flow Statements</h1>
    <hr>
    <?php
        $season  = 2;

        switch($season){
            case 1:
                echo "spring";
                break;
            case 2:
                echo "summar";
                break;
            case 3:
                echo "autumn";
                break;
            case 4:
                echo "winter";
                break;
            default:
                echo "invaild season";
        }
    
    ?>
</body>
</html>