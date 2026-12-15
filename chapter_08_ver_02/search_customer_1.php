<?php
 require("validate_user.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Management</title>
    <link href="css/bootstrap.css" rel="stylesheet" />
    <script src="js/bootstrap.bundle.js"></script>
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

                <form action="search_customer_2.php" method="post" class="form col-lg-12 mx-auto my-1">
                    <h4 class="display-6 text-left text-info bg-dark p-3">Search Customers</h4>
                    
                    <label for="searchBy">Search by</label>                
                    <select name="searchBy" class="form-control" id="searchBy">
                        <option value="name">Customer Name</option>
                        <option value="contact">Contact Number</option>
                        <option value="address">Address</option>
                        <option value="cid">Customer ID</option>
                    </select>
                    
                    <label for="keywords">Keywords</label>                                  
                    <input type="text" name="keywords" id="keywords" class="form-control" placeholder="Enter search keywords" required>
                    
                    <input type="submit" class="btn btn-dark col-3 mt-3" value="Search">
                </form>

            </div><!-- end of col 12-->

        </div><!-- end of row-->
    </div><!-- end of container -->

</body>
</html>