<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>working with PHP Control Flow Statements</h1>
    <hr>
    <?php

        // if with else if
        $marks = 85;

        if($marks >= 80)
            echo "Distinction";
        else if($marks >= 70)
            echo "Merit";
        else if ($marks >= 60)
            echo "Pass";
        else
            echo "Fail";

    ?>



</body>
</html>