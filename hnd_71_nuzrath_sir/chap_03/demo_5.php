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
        $filename = "";

        switch($season){
            case 1:
                $filename = "spring.jfif";
                break;
            case 2:
                $filename = "summer.jfif";
                break;
            case 3:
                $filename = "autumn.jfif";
                break;
            case 4:
                $filename = "winter.jfif";
                break;
            default:
                $filename = "invalid.jfif";
        }
    ?>

        <img src="images/<?= $filename; ?>" alt="">



</body>
</html>