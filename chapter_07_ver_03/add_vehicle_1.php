<?php
 require("validate_user.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Cars</title>
    <link href="css/bootstrap.css" rel="stylesheet" />
    <script src="js/bootstrap.bundle.js">
    </script>
</head>
<body>
    <div class="container bg-dark">
        <img src="images/top_banner.jpg" class="d-block m-auto">        
    </div>

    <!--nav bar code starts here-->
        <?php include("navbar_inc.php"); ?>
    <!--nav bar code finishes here-->


    <div class="container">
        <div class="row">

            <div class="col-lg-4 col-md-4">
            <h3>welcome to premium cars dashboard</h3>
            </div><!-- end of col 4-->

            <div class="col-lg-8 col-md-8">
                

                <form action="add_vehicle_2.php" method="post" class="form col-lg-8  mx-auto my-1"
                    enctype="multipart/form-data"
                >
                <h4 class="display-6 text-left text-info bg-dark p-3">Vehicle Maitenance</h4>
                <h5 class="text-left mb-4">Add New Vehicles</h5>

                <label for="">Vehicle Make</label>
                <div class="input-group mb-3">                    
                    <span class="input-group-text">T</span>
                    <input type="text" name="make" class="form-control" placeholder="i.e Toyota">
                </div>
                
                <label for="">Vehicle Make</label>
                <div class="input-group  mb-3">                    
                    <span class="input-group-text">T</span>
                    <input type="desription" name="model" 
                    class="form-control" placeholder="i.e Vitz">
                </div>

                <label for="">Price [in Millions]</label>
                <div class="input-group  mb-3">                    
                    <span class="input-group-text">$</span>
                    <input type="number" name="price" class="form-control" placeholder="">
                </div>

                

                <label for="">Picture</label>
                <div class="input-group  mb-3">                    
                    <span class="input-group-text">$</span>
                    <input type="file" name="picture" accept="image/jpeg" class="form-control" placeholder="">
                </div>

                <label for=""></label>
                <input type="submit" class="btn btn-dark col-3" value="Add Now">
                <input type="reset" class="btn btn-secondary col-3" value="Cancel">

                </form>


            </div><!-- end of col 8-->

        </div><!-- end of row-->
    </div><!-- end of container -->


</body>
</html>