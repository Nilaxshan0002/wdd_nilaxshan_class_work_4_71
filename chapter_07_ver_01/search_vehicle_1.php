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

            

            <div class="col-lg-12 col-md-12">
                

                <form action="search_vehicle_2.php" method="post" class="form col-lg-12  mx-auto my-1"
                    enctype="multipart/form-data"
                >
                <h4 class="display-6 text-left text-info bg-dark p-3">Search Vehicles</h4>
                
                <label for="">Search by</label>                
                    <select name="searchBy"  class="form-control " id="">
                        <option value="make">Make</option>
                        <option value="model">Model</option>
                        <option value="price">Price</option>
                        <option value="vid">ID</option>
                    </select>
                
                
                <label for="">Keywords</label>                                  
                
                    <input type="text" name="keywords" class="form-control" placeholder="7">
                

                <label for=""></label>
                <input type="submit" class="btn btn-dark col-3" value="Search">
                

                </form>


            </div><!-- end of col 8-->

        </div><!-- end of row-->
    </div><!-- end of container -->


</body>
</html>