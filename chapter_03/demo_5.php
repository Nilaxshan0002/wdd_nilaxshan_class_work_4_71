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
        // Set the season (1-4)
        $season = 2;
        $filename = "";

        switch($season) {
            case 1:
                $filename = "spring.jpg";
                break;
            case 2:
                $filename = "summer.jpg";
                break;
            case 3:
                $filename = "autumn.jpg";
                break;
            case 4:
                $filename = "winter.jpg";
                break;
            default:
                $filename = "invalid.png";
                break;
        }
    ?>

    <img src="images/<?php echo $filename; ?>" alt="Season Image" width="400">

</body>
</html>
