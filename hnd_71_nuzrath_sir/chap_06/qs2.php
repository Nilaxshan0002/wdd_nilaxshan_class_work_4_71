<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Working with Query Strings.</h1>
    <hr>
    <h3>Selected Vehicle</h3>
    <?php
        /*echo "<pre>";
        print_r($_REQUEST);
        die();*/

        $make  = $_REQUEST['make'];
        $model = $_REQUEST['model'];

        echo "selected make   : $make <br />";
        echo "selected model  : $model <br />";
    ?>


</body>
</html>