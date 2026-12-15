<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Vehicle Info</h1>
    <hr >

    <h2>User Entered data [Front End]</h2>

    <?php
    //debug code
    /*echo "<pre>";
    print_r($_POST);
    die('debug - stop');*/

        /*$make  = $_POST['make'];
        $model = $_POST['model'];

        $make  = $_GET['make'];
        $model = $_GET['model'];*/

        $make  = $_REQUEST['make'];
        $model = $_REQUEST['model'];

        echo "selected make   : $make <br />";
        echo "selected model  : $model <br />";

    ?>

</body>
</html>