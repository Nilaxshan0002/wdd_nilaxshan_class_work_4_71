<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="../css/bootstrap.css" rel="stylesheet" />
    <script src="../js/bootstrap.bundle.js"></script>
    <style>
    </style>
</head>

<body>
    <div class="container">
    <div class="col-lg-6 d-block m-auto">
    
    
    <h1>File Uploading Demo - 1/2</h1>
    <hr>    
    <form action="upload_test_2.php" method="post"
        enctype="multipart/form-data">

    <label for="Make">Make</label>
    <input type="text" name="make" id="" class="form-control"> <br />

    <label for="Model">Model</label>
    <input type="text" name="model" id=""  class="form-control"> <br />

    <label for="picture">Picture</label>
    <input type="file" name="picture" id="" class="form-control"> <br />


    <input type="submit" value="Register" class="btn btn-dark">
    <input type="reset" value="Cancel" class="btn btn-warning">

    

    </form>

    </div>
    </div>

</body>
</html>