<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehicle Type</title>
</head>
<body>
    <h1>Vehicle Type</h1>
    <hr>

    <h2>User Entered Data (Front End)</h2>

    <?php
    // Debug code (optional)
    // echo "<pre>";
    // print_r($_POST);
    // die('debug - stop');

    // Access form data safely
    // You can use $_REQUEST to handle both GET and POST methods
    $make = $_REQUEST['make'];
    $model = $_REQUEST['model'];

    echo "Selected Make: $make <br />";
    echo "Selected Model: $model <br />";
    ?>
</body>
</html>
